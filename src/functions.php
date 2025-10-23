<?php

if (! function_exists('money')) {
    function money($value)
    {
        return 'RM ' . number_format($value, 2);
    }
}
