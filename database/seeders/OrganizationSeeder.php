<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Division;
use App\Models\Position;
use App\Models\SubDepartment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $structure = [
            [
                'name' => 'Direktorat Operasional',
                'code' => 'DOP',
                'departments' => [
                    ['name' => 'Operasional', 'code' => 'OPS', 'sub_departments' => [['name' => 'Logistik', 'code' => 'LOG'], ['name' => 'Fasilitas', 'code' => 'FAS']]],
                    ['name' => 'Keuangan', 'code' => 'KEU', 'sub_departments' => [['name' => 'Akuntansi', 'code' => 'AKU'], ['name' => 'Treasury', 'code' => 'TRE']]],
                ],
            ],
            [
                'name' => 'Direktorat SDM & Umum',
                'code' => 'DSU',
                'departments' => [
                    ['name' => 'Human Capital', 'code' => 'HC', 'sub_departments' => [['name' => 'Recruitment', 'code' => 'REC'], ['name' => 'People Development', 'code' => 'PPL']]],
                    ['name' => 'General Affairs', 'code' => 'GA', 'sub_departments' => [['name' => 'Legal', 'code' => 'LEG'], ['name' => 'Pengadaan', 'code' => 'PNG']]],
                ],
            ],
            [
                'name' => 'Direktorat Komersial',
                'code' => 'DKO',
                'departments' => [
                    ['name' => 'Marketing', 'code' => 'MKT', 'sub_departments' => [['name' => 'Branding', 'code' => 'BRD'], ['name' => 'Komunikasi Korporasi', 'code' => 'KKP']]],
                    ['name' => 'Sales', 'code' => 'SLS', 'sub_departments' => [['name' => 'Ritel', 'code' => 'RTL'], ['name' => 'Institusi', 'code' => 'INS']]],
                ],
            ],
        ];

        foreach ($structure as $divisionData) {
            $division = Division::updateOrCreate(
                ['code' => $divisionData['code']],
                ['name' => $divisionData['name']],
            );

            foreach ($divisionData['departments'] as $departmentData) {
                $department = Department::updateOrCreate(
                    ['code' => $departmentData['code']],
                    ['division_id' => $division->id, 'name' => $departmentData['name']],
                );

                foreach ($departmentData['sub_departments'] as $subDepartmentData) {
                    SubDepartment::updateOrCreate(
                        ['code' => $subDepartmentData['code']],
                        ['department_id' => $department->id, 'name' => $subDepartmentData['name']],
                    );
                }
            }
        }

        $positions = [
            ['name' => 'General Manager', 'code' => 'GM'],
            ['name' => 'Manajer', 'code' => 'MGR'],
            ['name' => 'Supervisor', 'code' => 'SVP'],
            ['name' => 'Staff', 'code' => 'STF'],
            ['name' => 'Administrasi', 'code' => 'ADM'],
            ['name' => 'Operator', 'code' => 'OPR'],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(['code' => $position['code']], $position);
        }
    }
}
