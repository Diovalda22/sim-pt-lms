<?php

namespace app\components;

class NumberHelper
{

    /**
     * Pembulatan angka aturan pajak
     * @param float $n
     * @return float
     */
    public static function bulatkan(float $n): int
    {
        $nn = (int) $n;
        if ($n - $nn >= 0.5) {
            return $nn + 1;
        }
        return $nn;
    }
}
