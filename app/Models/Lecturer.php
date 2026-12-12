<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    // Bisa digunakan jika dosen bisa punya akun
    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class, 'study_program_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'lecturer_id', 'id');
    }
}
