<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class QrScannerController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    /**
     * Show the QR scanner page.
     */
    public function index()
    {
        return view('attendance.qr-scanner');
    }

    /**
     * Process a QR code scan.
     */
    public function scan(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
        ]);

        $result = $this->attendanceService->processQrScan(
            $request->input('qr_data'),
            $request->ip()
        );

        return response()->json($result);
    }
}
