<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\Shift;
use App\Models\SubDepartment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');
        $hrDivision = Division::where('code', 'DSU')->first();
        $hrDepartment = Department::where('code', 'HC')->first();
        $hrSubDepartment = SubDepartment::where('code', 'REC')->first();
        $opsDivision = Division::where('code', 'DOP')->first();
        $opsDepartment = Department::where('code', 'OPS')->first();
        $opsSubDepartment = SubDepartment::where('code', 'LOG')->first();
        $regularShift = Shift::where('code', 'REG')->first();

        $accounts = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@interskala.id',
                'role' => 'super-admin',
                'nik' => 'KRY-0001',
                'division_id' => $hrDivision?->id,
                'department_id' => $hrDepartment?->id,
                'sub_department_id' => $hrSubDepartment?->id,
                'position_id' => Position::where('code', 'GM')->value('id'),
                'manager_id' => null,
            ],
            [
                'name' => 'Human Capital',
                'email' => 'hr@interskala.id',
                'role' => 'hr',
                'nik' => 'KRY-0002',
                'division_id' => $hrDivision?->id,
                'department_id' => $hrDepartment?->id,
                'sub_department_id' => $hrSubDepartment?->id,
                'position_id' => Position::where('code', 'MGR')->value('id'),
                'manager_id' => null,
            ],
            [
                'name' => 'Manager Operasional',
                'email' => 'manager@interskala.id',
                'role' => 'manager',
                'nik' => 'KRY-0003',
                'division_id' => $opsDivision?->id,
                'department_id' => $opsDepartment?->id,
                'sub_department_id' => $opsSubDepartment?->id,
                'position_id' => Position::where('code', 'MGR')->value('id'),
                'manager_id' => null,
            ],
            [
                'name' => 'Karyawan Contoh',
                'email' => 'employee@interskala.id',
                'role' => 'employee',
                'nik' => 'KRY-0004',
                'division_id' => $opsDivision?->id,
                'department_id' => $opsDepartment?->id,
                'sub_department_id' => $opsSubDepartment?->id,
                'position_id' => Position::where('code', 'STF')->value('id'),
                'manager_id' => null,
            ],
            [
                'name' => 'Staff GA',
                'email' => 'ga@interskala.id',
                'role' => 'ga',
                'nik' => 'KRY-0005',
                'division_id' => $hrDivision?->id,
                'department_id' => Department::where('code', 'GA')->value('id'),
                'sub_department_id' => SubDepartment::where('code', 'LEG')->value('id'),
                'position_id' => Position::where('code', 'STF')->value('id'),
                'manager_id' => null,
            ],
        ];

        $managerEmployee = null;

        foreach ($accounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $password,
                    'email_verified_at' => now(),
                    'role_id' => Role::where('slug', $account['role'])->value('id'),
                    'is_active' => true,
                ],
            );

            $employee = Employee::firstOrCreate(
                ['nik' => $account['nik']],
                [
                    'user_id' => $user->id,
                    'full_name' => $account['name'],
                    'gender' => 'Laki-laki',
                    'mobile_phone' => '+62 8123456789',
                    'division_id' => $account['division_id'],
                    'department_id' => $account['department_id'],
                    'sub_department_id' => $account['sub_department_id'],
                    'position_id' => $account['position_id'],
                    'manager_id' => $managerEmployee?->id,
                    'shift_id' => $regularShift?->id,
                    'join_date' => now()->subYears(2),
                    'is_active' => true,
                ],
            );

            if ($account['role'] === 'manager') {
                $managerEmployee = $employee;
            }
        }
    }
}
