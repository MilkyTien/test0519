<?php

namespace App\Services;

class PasswordService
{
    /**
     * Generate a random password.
     *
     * @param int $length
     * @param bool $includeSymbols
     * @return string
     */
    public function generate($length = 16, $includeSymbols = false)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        
        if ($includeSymbols) {
            $characters .='!@#$%^&*()-+';
        }

        $password = substr(str_shuffle(str_repeat($characters,5) ), 0, $length);

        return $password;
    }
}    