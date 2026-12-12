<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Services\LecturerService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LecturerSeeder extends Seeder
{
    public LecturerService $lecturerService;
    public $studyPrograms;

    public function __construct($studyPrograms)
    {
        $this->lecturerService = new LecturerService();
        $this->studyPrograms = $studyPrograms;
    }

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $lecturers = [];
        $studyProgram_informatika = $this->studyPrograms->where('name', 'Teknik Informatika')->first();
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '1234567890',
            'name' => 'Arvita Agus Kurniasari, S.ST., M.Tr.Kom',
            'email' => 'arvita@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '199305082022032013',
            'name' => 'Dia Bitari Mei Yuana, S.ST., M.Tr.Kom.',
            'email' => 'dia@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0028059202',
            'name' => 'Bety Etikasari, S.Pd, M.Pd',
            'email' => 'bety.etikasari@polije.ac.id',
            'phone' => '085233975628',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0023119402',
            'name' => 'Lalitya Nindita Sahenda, S.Pd., M.T.',
            'email' => 'lalitya.ns@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0017018808',
            'name' => 'I Gede Wiryawan, S.Kom., M.Kom.',
            'email' => 'wiryawan@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0016087806',
            'name' => 'Beni Widiawan, S.ST, MT',
            'email' => 'beni@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0029058906',
            'name' => 'Taufiq Rizaldi, S.ST., M.T.',
            'email' => 'taufiq_r@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0003028302/7535761662130232',
            'name' => 'Ir. Hendra Yufit Riskiawan, S.Kom, M.Cs',
            'email' => 'yufit@polije.ac.id',
            'phone' => '085649222290',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0027029002',
            'name' => 'Trismayanti Dwi P, S.Kom, M.Cs',
            'email' => 'trismayanti@polije.ac.id',
            'phone' => '085859184555',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0023049404',
            'name' => 'Mochammad Rifki Ulil Albaab, ST., M.Tr.T.',
            'email' => 'mochrifki@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0004039801',
            'name' => 'Pramuditha Shinta Dewi Puspitasari, S.Kom., M.Kom.',
            'email' => 'pramuditha@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0003089203',
            'name' => 'Ahmad Fahriyannur Rosyady, S.Kom., M.MT',
            'email' => 'ahmad.fahriyannur@polije.ac.id',
            'phone' => '085231501261',
        ]);
        $lecturers[] = $this->lecturerService->create([
            'study_program_id' => $studyProgram_informatika->id,
            'number'  => '0025049303',
            'name' => 'Shabrina Choirunnisa, S.Kom., M.Kom.',
            'email' => 'shabrinacnisa@polije.ac.id',
            'phone' => '085231501261',
        ]);
        return $lecturers;
    }
}
