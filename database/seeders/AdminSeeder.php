<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // Create a default admin user
       Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'), // Replace 'password' with the desired admin password
    ]);

    // Add admin role to the user
    // $adminUser = Admin::where('email', 'admin@example.com')->first();
    // // if ($adminUser) {
    // //     $adminUser->assignRole('admin');
    // // }

    }
}
