<?php

namespace App\Enums;

enum SubmissionType: string
{
    case SubjectEnrollment = 'subject_enrollment'; // Pengajuan pendaftaran mata kuliah
    case ResearchObservasion = 'research_observasion'; // Pengajuan observasi penelitian
    case Internship = 'internship'; // Pengajuan Praktik Kerja Lapangan (PKL)
    case FinalProject = 'final_project'; // Pengajuan tugas akhir

    public function getLabel(): string
    {
        return match ($this) {
            self::SubjectEnrollment => __('submissions.' . $this->value . '.label'),
            self::ResearchObservasion => __('submissions.' . $this->value . '.label'),
            self::Internship => __('submissions.' . $this->value . '.label'),
            self::FinalProject => __('submissions.' . $this->value . '.label'),
        };
    }
}
