<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Akses penuh ke semua modul, pengaturan sistem, dan log audit.'],
            ['name' => 'HR / People & Governance', 'slug' => 'hr', 'description' => 'Kelola Data Master, Payroll, Recruitment, Training, KPI, dan approval akhir.'],
            ['name' => 'Manager / Supervisor', 'slug' => 'manager', 'description' => 'Dashboard tim, approval pengajuan bawahan, dan penilaian KPI bawahan.'],
            ['name' => 'Employee', 'slug' => 'employee', 'description' => 'Akses ESS, payroll pribadi, training, dan AI Chat Assistant.'],
            ['name' => 'Staff GA / Legal / Vendor', 'slug' => 'ga', 'description' => 'Akses spesifik ke modul GA, Legal, dan Aset.'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
