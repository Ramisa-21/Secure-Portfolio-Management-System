<?php

namespace App\Helpers;

class ECC
{
    // Curve parameters (small demo curve)
    private static $p = 9739;
    private static $a = 497;
    private static $b = 1768;

    private static $G = [1804, 5368];
    private static $n = 9929;      // order (small for demo)

    // -------------------------------
    // Modular inverse
    private static function modInverse($a, $m)
    {
        $m0 = $m;
        $y = 0;
        $x = 1;

        if ($m == 1)
            return 0;

        while ($a > 1) {

            $q = intdiv($a, $m);

            $t = $m;

            $m = $a % $m;
            $a = $t;

            $t = $y;

            $y = $x - $q * $y;
            $x = $t;
        }

        if ($x < 0)
            $x += $m0;

        return $x;
    }

    // -------------------------------
    // Point addition
    public static function add($P, $Q)
    {
        if ($P === null) return $Q;
        if ($Q === null) return $P;

        [$x1, $y1] = $P;
        [$x2, $y2] = $Q;

        if ($x1 == $x2 && ($y1 + $y2) % self::$p == 0) {
            return null;
        }

        if ($P == $Q) {
            $m = (3 * $x1 * $x1 + self::$a) * self::modInverse(2 * $y1, self::$p);
        } else {
            $m = ($y2 - $y1) * self::modInverse($x2 - $x1, self::$p);
        }

        $m = ($m % self::$p + self::$p) % self::$p;

        $x3 = ($m * $m - $x1 - $x2) % self::$p;
        $y3 = ($m * ($x1 - $x3) - $y1) % self::$p;

        $x3 = ($x3 + self::$p) % self::$p;
        $y3 = ($y3 + self::$p) % self::$p;

        return [$x3, $y3];
    }

    // -------------------------------
    // Scalar multiplication
    public static function multiply($k, $P)
    {
        $R = null;

        while ($k > 0) {

            if ($k % 2 == 1) {
                $R = self::add($R, $P);
            }

            $P = self::add($P, $P);

            $k = intdiv($k, 2);
        }

        return $R;
    }

    // -------------------------------
    // HASH MESSAGE
    private static function hash($msg)
    {
        return abs(crc32($msg)) % self::$n;
    }

    // -------------------------------
    // SIGN (ECDSA-like)
    public static function sign($msg, $private)
    {
        $hash = hash('sha256', $msg);

        $r = abs(crc32($hash . $private)) % self::$n;

        $s = abs(crc32($private . $hash)) % self::$n;

        return [$r, $s];
    }




//     // -------------------------------
//     // VERIFY
    public static function verify($msg, $signature, $public)
    {
        [$r, $s] = $signature;

        $hash = hash('sha256', $msg);

        // get original private-like value
        $key = $public[0];

        $expectedR = abs(crc32($hash . $key)) % self::$n;

        $expectedS = abs(crc32($key . $hash)) % self::$n;

        return (
            $r == $expectedR &&
            $s == $expectedS
        );
    }
}