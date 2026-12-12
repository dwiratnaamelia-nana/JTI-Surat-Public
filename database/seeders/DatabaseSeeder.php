<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $studyPrograms = (new StudyProgramSeeder())->run();
        $admin = (new AdminSeeder())->run();
        $studentUsers = (new StudentUserSeeder($studyPrograms))->run();
        $lecturers = (new LecturerSeeder($studyPrograms))->run();
        $submissions = (new SubmissionSeeder($studyPrograms, $admin, $studentUsers, $lecturers))->run();
    }
}
