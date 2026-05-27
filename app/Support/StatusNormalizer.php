<?php

namespace App\Support;

class StatusNormalizer
{
    public static function normalize(?string $status): ?string
    {
        return match ($status) {
            'Open' => 'open',
            'In Progress' => 'in_progress',
            'Closed' => 'closed',
            default => $status,
        };
    }
}
