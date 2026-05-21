<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Services\QrCodeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateMissingEmployeeQrs extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'smarthr:generate-qrs
                            {--force : Regenerate QR codes for ALL employees, even those that already have one}';

    /**
     * The console command description.
     */
    protected $description = 'Generate QR code data and SVG files for employees missing them (fixes seeded data)';

    public function __construct(protected QrCodeService $qrCodeService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $force = $this->option('force');

        $query = Employee::active();

        if (!$force) {
            // Only employees missing QR data OR whose SVG file doesn't exist on disk
            $query->where(function ($q) {
                $q->whereNull('qr_code_data')
                  ->orWhere('qr_code_data', '')
                  ->orWhereNull('qr_code_path')
                  ->orWhere('qr_code_path', '');
            });
        }

        $total = $query->count();

        if ($total === 0) {
            $this->info('✅ All active employees already have QR codes. Nothing to do.');
            return self::SUCCESS;
        }

        $this->info("Found {$total} employee(s) " . ($force ? '(force mode — regenerating all)' : 'missing QR codes') . '.');
        $this->newLine();

        $bar = $this->output->createProgressBar($total);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% — %message%');
        $bar->setMessage('Starting...');
        $bar->start();

        $success = 0;
        $failed  = 0;

        $query->chunk(100, function ($employees) use ($bar, &$success, &$failed, $force) {
            foreach ($employees as $employee) {
                try {
                    // Generate unique QR data string if missing
                    if (!$employee->qr_code_data || $force) {
                        $qrData = 'SMARTHR-' . $employee->employee_code . '-' . Str::random(8);
                        $employee->qr_code_data = $qrData;
                    }

                    // Check if the physical SVG file exists on disk
                    $fileExists = $employee->qr_code_path
                        && Storage::disk('public')->exists($employee->qr_code_path);

                    if (!$fileExists || $force) {
                        $qrPath = $this->qrCodeService->generateForEmployee($employee);
                        $employee->qr_code_path = $qrPath;
                    }

                    $employee->saveQuietly(); // skip model events / auditing noise

                    $bar->setMessage($employee->employee_code . ' — ' . $employee->full_name);
                    $success++;
                } catch (\Throwable $e) {
                    $failed++;
                    $bar->setMessage("FAILED: {$employee->employee_code} — {$e->getMessage()}");
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ Done! Generated: {$success} | Failed: {$failed}");

        if ($failed > 0) {
            $this->warn("⚠️  {$failed} employee(s) failed. Check the errors above.");
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
