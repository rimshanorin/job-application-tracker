<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case APPLIED = 'applied';

    case REVIEWING = 'reviewing';

    case INTERVIEW = 'interview';

    case OFFER = 'offer';

    case REJECTED = 'rejected';
}
