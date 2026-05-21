<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Aadhaar Card',        'code' => 'AADHAAR',      'is_required' => true],
            ['name' => 'PAN Card',            'code' => 'PAN',          'is_required' => true],
            ['name' => 'Passport',            'code' => 'PASSPORT',     'is_required' => false],
            ['name' => 'Degree Certificate',  'code' => 'DEGREE',       'is_required' => false],
            ['name' => 'Offer Letter',        'code' => 'OFFER_LETTER', 'is_required' => true],
            ['name' => 'Employment Contract', 'code' => 'CONTRACT',     'is_required' => true],
            ['name' => 'Experience Letter',   'code' => 'EXP_LETTER',   'is_required' => false],
            ['name' => 'Salary Slip',         'code' => 'SALARY_SLIP',  'is_required' => false],
            ['name' => 'Profile Photo',       'code' => 'PHOTO',        'is_required' => false],
            ['name' => 'Bank Proof',          'code' => 'BANK_PROOF',   'is_required' => false],
            ['name' => 'Other',               'code' => 'OTHER',        'is_required' => false],
        ];

        foreach ($categories as $cat) {
            DocumentCategory::firstOrCreate(
                ['code' => $cat['code']],
                array_merge($cat, ['is_active' => true])
            );
        }

        $this->command->info('Document categories seeded: ' . DocumentCategory::count());
    }
}
