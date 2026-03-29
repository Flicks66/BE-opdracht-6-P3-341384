<?php

class Validator
{
    public static function validateDateRange($start, $end)
    {
        $errors = [];

        if (empty($start) || empty($end)) {
            $errors[] = "Datums mogen niet leeg zijn";
        }

        if (!empty($start) && !empty($end) && $start > $end) {
            $errors[] = "Startdatum mag niet na einddatum liggen";
        }

        return $errors;
    }
}