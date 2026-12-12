<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id'); // Id mahasiswa yang mengajukan; Id dari tabel students
            $table->unsignedBigInteger('lecturer_id'); // Id dari tabel lecturers
            $table->unsignedBigInteger('study_program_id'); // Id dari tabel study_programs
            $table->string('research_title', 125)->nullable(); // Digunakan ketika jenis pengajuan observasi penelitian atau Survey Tugas Akhir
            $table->string('recipient_name', 60)->nullable();
            $table->string('partner_name', 60); // Nama mitra
            $table->string('number', 40);
            $table->string('type', 40); // Berdasarkan enum SubmissionType
            $table->date('date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('placement', 40); // Berdasarkan enum Placement (Kebutuhan pelaksanaan eksternal/internal)
            $table->text('address')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 40);
            $table->unsignedBigInteger('reviewer_id')->nullable(); // admin id
            $table->text('notes')->nullable(); // reviewer notes
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'number'], 'submissions|student_id-number');
            $table->index(['status'], 'submissions|status');
        });
        Schema::create('submission_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('submission_id');
            $table->unsignedBigInteger('member_id'); // Id dari tabel students (anggota kelompok)
            $table->timestamps();
            $table->index(['submission_id', 'member_id'], 'submission_id-member_id');
            $table->index(['member_id'], 'member_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('submission_members');
    }
};
