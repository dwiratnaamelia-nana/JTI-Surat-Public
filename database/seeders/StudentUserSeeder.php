<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Services\UserService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentUserSeeder extends Seeder
{
    public UserService $userService;
    public $studyPrograms;

    public function __construct($studyPrograms)
    {
        $this->userService = new UserService();
        $this->studyPrograms = $studyPrograms;
    }

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $studentUsers = [];
        $studyProgram_informatika = $this->studyPrograms->where('name', 'Teknik Informatika')->first();
        $studentUsers[] = $user = $this->userService->create([
            'name' => 'Dwi Ratna Amelia',
            'email' => 'dwi@app.com',
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => UserRole::User->value,
            'phone' => '085231501261',
        ]);
        $user->student()->create([
            'number'  => 'E41220092',
            'study_program_id' => $studyProgram_informatika->id,
        ]);
        $studentUsers[] = $user = $this->userService->create([
            'name' => 'Alya Putri',
            'email' => 'alya@app.com',
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => UserRole::User->value,
            'phone' => '082345678901',
        ]);
        $user->student()->create([
            'number'  => 'E41220093',
            'study_program_id' => $studyProgram_informatika->id,
        ]);
        $studentUsers[] = $user = $this->userService->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@app.com',
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => UserRole::User->value,
            'phone' => '081234567890',
        ]);
        $user->student()->create([
            'number'  => 'E41220094',
            'study_program_id' => $studyProgram_informatika->id,
        ]);
        return $studentUsers;
    }
}
