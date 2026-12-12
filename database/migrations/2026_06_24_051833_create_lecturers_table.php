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
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('user_id')->index(); // Bisa digunakan jika dosen bisa punya akun
            $table->unsignedBigInteger('study_program_id')->index(); // program studi
            $table->string('number', 40)->index(); // nip/nidn
            $table->string('email', 125)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('name', 60);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
