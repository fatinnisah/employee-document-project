<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'department_id' => null
        ]);

        $admin = User::where('email', 'admin@mail.com')->first();
        $admin->assignRole('admin');
        

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@mail.com',
            'password' => Hash::make('password'),
            'department_id' => null
        ]);
    }
}
