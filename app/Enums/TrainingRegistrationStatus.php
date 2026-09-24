<?php

namespace App\Enums;

enum TrainingRegistrationStatus: string
{
    case Registered = 'registered';
    case Attended = 'attended';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
