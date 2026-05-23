<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Master Perusahaan Pertama
        $company1 = Company::create([
            'name' => 'PT. Andalan Global Sarana',
            'code' => 'AGS',
            'address' => 'Jakarta, Indonesia'
        ]);

        // Contoh Perusahaan Kedua jika nanti dibutuhkan (Multi-Company)
        $company2 = Company::create([
            'name' => 'PT. Jayadi Global Personal Indonesia',
            'code' => 'JGPI',
            'address' => 'Jakarta, Indonesia'
        ]);

        // 2. Buat Master Departemen untuk PT. Andalan Global Services (AGS)
        $deptIt = Department::create([
            'company_id' => $company1->id,
            'name' => 'Information Technology',
            'code' => 'IT'
        ]);

        Department::create([
            'company_id' => $company1->id,
            'name' => 'Finance & Accounting',
            'code' => 'FIN'
        ]);

        Department::create([
            'company_id' => $company1->id,
            'name' => 'General Affair',
            'code' => 'GA'
        ]);

        Department::create([
            'company_id' => $company1->id,
            'name' => 'Logistik',
            'code' => 'LOG'
        ]);

        Department::create([
            'company_id' => $company2->id,
            'name' => 'AKADEMIK',
            'code' => 'AKAD'
        ]);

        Department::create([
            'company_id' => $company2->id,
            'name' => 'Human Resource Department',
            'code' => 'HRD'
        ]);

        // 3. Otomatis pasangkan akun utama Anda ke Perusahaan AGS dan Departemen IT
        $mainUser = User::where('email', 'itd.central@jgec.jp')->first();
        if ($mainUser) {
            $mainUser->update([
                'company_id' => $company1->id,
                'department_id' => $deptIt->id,
                'role' => 'Admin'
            ]);
        }
    }
}
