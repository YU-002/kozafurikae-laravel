<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Patient::create(['name_in_rececon' => 'テスト　太郎']);
        Patient::create(['name_in_rececon' => 'テスト　花子']);
        Patient::create(['name_in_rececon' => 'サンプル　一郎']);
    }
}
