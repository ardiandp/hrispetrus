<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveTypes = [
            ['name' => 'Cuti Tahunan', 'code' => 'CUTI_TAHUNAN', 'quota_days' => 12.0, 'is_paid' => true],
            ['name' => 'Cuti Sakit', 'code' => 'CUTI_SAKIT', 'quota_days' => 14.0, 'is_paid' => true],
            ['name' => 'Cuti Melahirkan', 'code' => 'CUTI_MELAHIRKAN', 'quota_days' => 90.0, 'is_paid' => true],
            ['name' => 'Cuti Penting', 'code' => 'CUTI_PENTING', 'quota_days' => 3.0, 'is_paid' => true],
            ['name' => 'Izin Terlambat', 'code' => 'IZIN_TERLAMBAT', 'quota_days' => 0.0, 'is_paid' => true],
            ['name' => 'Izin Pulang Cepat', 'code' => 'IZIN_PULANG_CEPAT', 'quota_days' => 0.0, 'is_paid' => true],
            ['name' => 'Dinas Luar', 'code' => 'DINAS_LUAR', 'quota_days' => 0.0, 'is_paid' => true],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::updateOrCreate(['code' => $leaveType['code']], $leaveType);
        }
    }
}
