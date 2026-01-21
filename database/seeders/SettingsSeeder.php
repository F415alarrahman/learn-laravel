<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            'token' => 'iniTokenSkripsiFaisal',
            'xusername' => 'faisalapi',
            'xpassword' => md5('faisal123'),
            'created_at' => now(),
        ]);
    }
}
