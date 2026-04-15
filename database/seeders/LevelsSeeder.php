<?php

namespace Database\Seeders;

use App\Models\LevelMdl;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'1st-Primary',
            'name_ar'=>'الأول-ابتدائي',
            'level_number'=>1,
        ]);
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'2nd-Primary',
            'name_ar'=>'الثاني-ابتدائي',
            'level_number'=>2,
        ]);
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'3rd-Primary',
            'name_ar'=>'الثالث-ابتدائي',
            'level_number'=>3,
        ]);
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'4th-Primary',
            'name_ar'=>'الرابع-ابتدائي',
            'level_number'=>4,
        ]);
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'5th-Primary',
            'name_ar'=>'الخامس-ابتدائي',
            'level_number'=>5,
        ]);
        LevelMdl::create([
            'stage_id'=>1,
            'name_en'=>'6th-Primary',
            'name_ar'=>'السادس-ابتدائي',
            'level_number'=>6,
        ]);


        LevelMdl::create([
            'stage_id'=>2,
            'name_en'=>'1st-Middle',
            'name_ar'=>'الأول-الأعدادي',
            'level_number'=>1,
        ]);
        LevelMdl::create([
            'stage_id'=>2,
            'name_en'=>'2nd-Middle',
            'name_ar'=>'الثاني-الأعدادي',
            'level_number'=>2,
        ]);
        LevelMdl::create([
            'stage_id'=>2,
            'name_en'=>'3rd-Middle',
            'name_ar'=>'الثالث-الأعدادي',
            'level_number'=>3,
        ]);
        
        LevelMdl::create([
            'stage_id'=>3,
            'name_en'=>'1st-High',
            'name_ar'=>'الأول-الثانوي',
            'level_number'=>1,
        ]);
        LevelMdl::create([
            'stage_id'=>3,
            'name_en'=>'2nd-High',
            'name_ar'=>'الثاني-الثانوي',
            'level_number'=>2,
        ]);
        LevelMdl::create([
            'stage_id'=>3,
            'name_en'=>'3rd-High',
            'name_ar'=>'الثالث-الثانوي',
            'level_number'=>3,
        ]);       
        
    }
}
