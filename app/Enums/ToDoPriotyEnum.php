<?php

namespace App\Enums;

enum ToDoPriotyEnum: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';     
    public function label(): string
    {
        return match($this) {
            ToDoPriotyEnum::LOW => 'Low',
            ToDoPriotyEnum::MEDIUM => 'Medium',
            ToDoPriotyEnum::HIGH => 'High',
        };
    }
}
