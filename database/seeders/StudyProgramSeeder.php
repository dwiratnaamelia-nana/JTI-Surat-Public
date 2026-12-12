<?php

namespace Database\Seeders;

use App\Services\StudyProgramService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public StudyProgramService $studyProgramService;

    public function __construct()
    {
        $this->studyProgramService = new StudyProgramService();
    }

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $studyPrograms = [];
        $studyPrograms[] = $this->studyProgramService->create([
            'code' => 'MIF',
            'name' => 'Manajemen Informatika',
        ]);
        $studyPrograms[] = $this->studyProgramService->create([
            'code' => 'TKK',
            'name' => 'Teknik Komputer',
        ]);
        $studyPrograms[] = $this->studyProgramService->create([
            'code' => 'TRK',
            'name' => 'Teknologi Rekayasa Komputer',
        ]);
        $studyPrograms[] = $this->studyProgramService->create([
            'code' => 'INTER',
            'name' => 'Kelas Internasional',
        ]);
        // 
        $studyPrograms[] = $this->studyProgramService->create([
            'code' => 'TIF',
            'name' => 'Teknik Informatika',
        ]);
        return collect($studyPrograms);
    }
}
