<?php

namespace App\Enums;

enum NotificationType: string
{
    case UserSubmissionRejected = 'user_submission_rejected';
    case UserSubmissionOnProcess = 'user_submission_on_process';
    case UserSubmissionPrinted = 'user_submission_printed';
    case AdminSubmissionCreated = 'admin_submission_created';
}
