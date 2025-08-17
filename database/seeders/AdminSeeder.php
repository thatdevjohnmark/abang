<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    \App\Models\Admin::create([
        'name' => 'Super Admin',
        'email' => 'superadmin@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'superadmin',
        'status' => 'active',
    ]);

    \App\Models\Admin::create([
        'name' => 'Operator One',
        'email' => 'operator@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'operator',
        'status' => 'active',
    ]);
}
}
