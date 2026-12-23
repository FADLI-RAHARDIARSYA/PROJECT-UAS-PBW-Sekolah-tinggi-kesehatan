<?php

namespace App\Support;

use Carbon\Carbon;

class PublicData
{
    public static function formatDate(string $date, bool $short = false): string
    {
        return Carbon::parse($date)
            ->locale('id')
            ->translatedFormat($short ? 'j M Y' : 'j F Y');
    }
}
