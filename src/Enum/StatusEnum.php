<?php
// src/Enum/StatusEnum.php

namespace App\Enum;

enum StatusEnum: string
{
    case Draft = 'draft';
    case Published = 'published';
    public function label(): string
    {
        return match($this) {
            StatusEnum::Draft     => 'Brouillon',
            StatusEnum::Published => 'Publié',
        };
    }
}