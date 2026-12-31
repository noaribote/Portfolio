<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeInterface;

final class SeasonalEvent
{
    public static function forDate(DateTimeInterface $date): ?string
    {
        $day = $date->format('m-d');
        return match (true) {

            $day >= '12-31' || $day <= '01-06' => 'fireworks',
            $day === '10-31' => 'halloween',
            $day >= '12-20' && $day <= '12-27' => 'christmas',
            
            default => null,
        };
    }
}
