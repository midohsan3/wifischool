<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Mohamed Ibrahim',
            'code'=>'AD01',
            'email'=>'mido_hsan@yahoo.com',
            'phone'=>'0502516985',
            'role_name'=>'Admin',
            'status'=>1,
            'password'=>bcrypt('admin'),
        ]);
    }
}
