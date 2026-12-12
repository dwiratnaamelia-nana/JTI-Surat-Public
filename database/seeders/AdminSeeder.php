<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Services\UserService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    /**
     * Run the database seeds.
     */
    public function run()
{
    $this->userService->create([
        'name' => 'Admin MIF',
        'email' => 'adminmif@gmail.com',
        'phone' => '081111111111',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => UserRole::Admin->value,
        'study_program_id' => 1,
    ]);

    $this->userService->create([
        'name' => 'Admin TKK',
        'email' => 'admintkk@gmail.com',
        'phone' => '082222222222',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => UserRole::Admin->value,
        'study_program_id' => 2,
    ]);

    $this->userService->create([
        'name' => 'Admin TRK',
        'email' => 'admintrk@gmail.com',
        'phone' => '083333333333',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => UserRole::Admin->value,
        'study_program_id' => 3,
    ]);

    $this->userService->create([
        'name' => 'Admin INTER',
        'email' => 'admininter@gmail.com',
        'phone' => '084444444444',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => UserRole::Admin->value,
        'study_program_id' => 4,
    ]);

    $this->userService->create([
        'name' => 'Admin TIF',
        'email' => 'admintif@gmail.com',
        'phone' => '085555555555',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => UserRole::Admin->value,
        'study_program_id' => 5,
    ]);
}
}
