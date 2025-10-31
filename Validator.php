<?php 

class Validator
{
    public static function string($value, $min = 1, $max = INF)
    {
        $value = trim($value);

        return strlen($value) >= $min && strlen($value) <= $max;
    }
    public static function number($value, $min = 1, $max = 10)
    {
        if (!is_numeric($value)) {
            return false;
        };

        $number = $value + 0; // Convert to number

        return $number >= $min && $number <= $max;
    }
    public static function decimal($value, $min = 0.01, $max = 10000.00)
    {
        if (!is_numeric($value)) {
            return false;
        };

        $number = $value + 0; // Convert to number

        return $number >= $min && $number <= $max;
    }   


}