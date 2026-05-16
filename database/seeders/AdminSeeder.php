<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::first();
        Admin::create([
            'name' => 'Mohamed Farag',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
        ]);

        Admin::create([
            'name' => 'Mohamed Admin',
            'email' => 'mohamedadmin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        Admin::create([
            'name' => 'Mohamed Supervisor',
            'email' => 'supervisor@gmail.com',
            'password' => bcrypt('password'),
        ]);
    }
}
