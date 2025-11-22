<?php

namespace App\Enums;

enum ToDoStatusEnum: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';


    public function label(): string
    {
        return match($this) {
            ToDoStatusEnum::PENDING => 'Pending',
            ToDoStatusEnum::IN_PROGRESS => 'In Progress',
            ToDoStatusEnum::COMPLETED => 'Completed',
        };
    }    
     
}