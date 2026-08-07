<?php

use Carbon\Carbon;

if (!function_exists('dateFormatted')) {
    function dateFormatted($date)
    {
        return Carbon::parse($date)->format('d F y, H:i');
    }
}
