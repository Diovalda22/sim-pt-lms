<?php

namespace app\components;


class MoneyHelper
{
    public static function terbilang($bilangan)
    {
        $bilangan = (int) abs($bilangan);

        $angka = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";

        if ($bilangan < 12) {
            $temp = " " . $angka[$bilangan];
        } else if ($bilangan < 20) {
            $temp = self::terbilang($bilangan - 10) . " belas";
        } else if ($bilangan < 100) {
            $temp = self::terbilang($bilangan / 10) . " puluh" . self::terbilang($bilangan % 10);
        } else if ($bilangan < 200) {
            $temp = " seratus" . self::terbilang($bilangan - 100);
        } else if ($bilangan < 1000) {
            $temp = self::terbilang($bilangan / 100) . " ratus" . self::terbilang($bilangan % 100);
        } else if ($bilangan < 2000) {
            $temp = " seribu" . self::terbilang($bilangan - 1000);
        } else if ($bilangan < 1000000) {
            $temp = self::terbilang($bilangan / 1000) . " ribu" . self::terbilang($bilangan % 1000);
        } else if ($bilangan < 1000000000) {
            $temp = self::terbilang($bilangan / 1000000) . " juta" . self::terbilang($bilangan % 1000000);
        }

        return $temp;
    }

    public static function terbilangDecimal($bilangan)
    {
        $decimal = explode('.', (string) $bilangan);
        $l1 = self::terbilang((float) $decimal[0]);
        $l2 = isset($decimal[1]) && ((float) $decimal[1]) > 0 ? ' koma ' . self::terbilang((float) $decimal[1]) : '';

        return $l1 . ' ' . $l2;
    }

    public static function floatvalue($val)
    {
        $val = str_replace(",", ".", $val);
        $val = preg_replace('/\.(?=.*\.)/', '', $val);
        return floatval($val);
    }
}
