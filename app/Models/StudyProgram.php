<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function students()
    {
        return $this->hasMany(Student::class, 'study_program_id', 'id');
    }

    public function lecturers()
    {
        return $this->hasMany(Lecturer::class, 'study_program_id', 'id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'study_program_id', 'id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'study_program_id', 'id');
    }
}
