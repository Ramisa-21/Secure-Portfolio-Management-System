<?php

namespace App\Helpers;

class RSA
{
    // Check if number is prime (simple)
    public static function isPrime($num)
    {
        if ($num < 2) return false;
        for ($i = 2; $i <= sqrt($num); $i++) {
            if ($num % $i == 0) return false;
        }
        return true;
    }

    // Generate random prime in range
    public static function generatePrime($min = 100, $max = 300)
    {
        do {
            $num = rand($min, $max);
        } while (!self::isPrime($num));

        return $num;
    }

    // GCD
    public static function gcd($a, $b)
    {
        while ($b != 0) {
            $temp = $b;
            $b = $a % $b;
            $a = $temp;
        }
        return $a;
    }

    // Modular inverse
    public static function modInverse($e, $phi)
    {
        for ($d = 1; $d < $phi; $d++) {
            if (($e * $d) % $phi == 1) {
                return $d;
            }
        }
        return null;
    }

    // Modular exponentiation
    public static function modExp($base, $exp, $mod)
    {
        $result = 1;
        $base = $base % $mod;

        while ($exp > 0) {
            if ($exp % 2 == 1) {
                $result = ($result * $base) % $mod;
            }
            $exp = intdiv($exp, 2);
            $base = ($base * $base) % $mod;
        }

        return $result;
    }

    // // Generate keys dynamically
    // public static function generateKeys()
    // {
    //     $p = self::generatePrime();
    //     $q = self::generatePrime();

    //     while ($p == $q) {
    //         $q = self::generatePrime();
    //     }

    //     $n = $p * $q;
    //     $phi = ($p - 1) * ($q - 1);

    //     // Choose e
    //     $e = 3;
    //     while (self::gcd($e, $phi) != 1) {
    //         $e += 2;
    //     }

    //     $d = self::modInverse($e, $phi);

    //     return [
    //         'public' => [$e, $n],
    //         'private' => [$d, $n],
    //         'p' => $p,
    //         'q' => $q
    //     ];
    // }

    // Encrypt
    public static function encrypt($message, $e, $n)
    {
        $cipher = [];

        foreach (str_split($message) as $char) {
            $cipher[] = self::modExp(ord($char), $e, $n);
        }

        return implode('-', $cipher);
    }

    // Decrypt
    public static function decrypt($cipher, $d, $n)
    {
        $message = '';

        foreach (explode('-', $cipher) as $char) {
            $message .= chr(self::modExp((int)$char, $d, $n));
        }

        return $message;
    }
}