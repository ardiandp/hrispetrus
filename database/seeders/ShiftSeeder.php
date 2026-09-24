<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shifts = [
            ['name' => 'Shift Pagi', 'code' => 'PAGI', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'break_start' => '12:00:00', 'break_end' => '13:00:00'],
            ['name' => 'Shift Siang', 'code' => 'SIANG', 'start_time' => '13:00:00', 'end_time' => '22:00:00', 'break_start' => '17:00:00', 'break_end' => '18:00:00'],
            ['name' => 'Shift Malam', 'code' => 'MALAM', 'start_time' => '20:00:00', 'end_time' => '05:00:00', 'break_start' => '00:00:00', 'break_end' => '01:00:00'],
            ['name' => 'Regular', 'code' => 'REG', 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'break_start' => '12:00:00', 'break_end' => '13:00:00'],
            ['name' => 'Flexible', 'code' => 'FLX', 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'break_start' => null, 'break_end' => null],
        ];

        foreach ($shifts as $shift) {
            Shift::updateOrCreate(['code' => $shift['code']], $shift);
        }
    }
}
