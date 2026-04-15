<?php

namespace Database\Seeders;

use App\Models\StageMdl;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StageMdl::create([
            'name_en'=>'Primary',
            'name_ar'=>'ابتدائي',
        ]);
        StageMdl::create([
            'name_en'=>'Middle',
            'name_ar'=>'اعدادي',
        ]);
        StageMdl::create([
            'name_en'=>'High',
            'name_ar'=>'ثانوي',
        ]);
    }
}
