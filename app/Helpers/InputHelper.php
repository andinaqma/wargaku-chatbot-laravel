<?php

namespace App\Helpers;


class InputHelper
{
    public static function checkInputType($input) {
        $akunKusus = ['ass1','ass2'];
        // Validasi email


        // Validasi NIK (hanya angka, panjang 16 karakter)
        if (preg_match('/^\d{16}$/', $input) || ctype_digit($input) || in_array($input, $akunKusus)) {
            return "nik";
        }

        elseif ($input) {
            return "email";
        }
        // Tidak cocok dengan email, NIK, atau angka
        else {
            return null;
        }
    }
}
