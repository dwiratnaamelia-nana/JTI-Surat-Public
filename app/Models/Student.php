<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class, 'study_program_id');
    }

    public function submits()
    {
        return $this->hasMany(Submission::class, 'student_id', 'id');
    }
    
    public function submissions(): BelongsToMany
    {
        return $this->belongsToMany(Submission::class, 'submission_members', 'member_id', 'submission_id');
    }
}
