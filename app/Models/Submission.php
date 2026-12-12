<?php

namespace App\Models;

use App\Casts\SafeHtmlContent;
use App\Enums\Placement;
use App\Enums\Status;
use App\Enums\SubmissionType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $appends = [
        'type_label',
        'status_label',
        'placement_label',
        'created_at_formatted',
        'updated_at_formatted',
        'date_formatted',
        'start_date_formatted',
        'end_date_formatted',
    ];

    protected function casts(): array
    {
        return [
            'address' => SafeHtmlContent::class,
            'description' => SafeHtmlContent::class,
            'notes' => SafeHtmlContent::class,
        ];
    }

    public function getNotesAttribute($value)
    {
        return $value ?: Status::tryFrom($this->status)?->getNotes() ?: '-';
    }

    public function getTypeLabelAttribute()
    {
        return SubmissionType::tryFrom($this->type)?->getLabel();
    }

    public function getPlacementLabelAttribute()
    {
        return Placement::tryFrom($this->placement)?->getLabel();
    }

    public function getStatusLabelAttribute()
    {
        return Status::tryFrom($this->status)?->getLabel();
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->formatDate($this->created_at);
    }

    public function getUpdatedAtFormattedAttribute()
    {
        return $this->formatDate($this->updated_at, 'D MMMM YYYY, HH:mm') . ' WIB';
    }

    public function getDateFormattedAttribute()
    {
        return $this->formatDate($this->date);
    }

    public function getStartDateFormattedAttribute()
    {
        return $this->formatDate($this->start_date);
    }

    public function getEndDateFormattedAttribute()
    {
        return $this->formatDate($this->end_date);
    }

    private function formatDate($date, $format = 'D MMMM YYYY') {
        return blank($date) ? '' : Carbon::parse($date)->setTimezone('Asia/Jakarta')->locale('id')->isoFormat($format);
    }
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturer_id');
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class, 'study_program_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'submission_members', 'submission_id', 'member_id');
    }
}
