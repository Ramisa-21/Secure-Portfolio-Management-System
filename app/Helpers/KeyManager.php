<?php

namespace App\Helpers;
use App\Helpers\ECC;

class KeyManager
{

    public static function generateKeys()
    {
        $p = RSA::generatePrime();
        $q = RSA::generatePrime();

        while ($p == $q) {
            $q = RSA::generatePrime();
        }

        $n = $p * $q;
        $phi = ($p - 1) * ($q - 1);

        $e = 3;

        while (RSA::gcd($e, $phi) != 1) {
            $e += 2;
        }

        $d = RSA::modInverse($e, $phi);

        return [
            'public' => [$e, $n],
            'private' => [$d, $n]
        ];
    }


    public static function protectPrivateKey($privateKey)
    {
        // Get MASTER PUBLIC KEY from .env
        $masterPublic =
            json_decode(env('MASTER_RSA_PUBLIC_KEY'), true);

        // Convert array → string
        $privateKeyString = json_encode($privateKey);

        // Encrypt using MASTER PUBLIC KEY
        return RSA::encrypt(
            $privateKeyString,
            $masterPublic[0],
            $masterPublic[1]
        );
    }


    public static function unprotectPrivateKey($encryptedPrivateKey)
    {
        // Get MASTER PRIVATE KEY from .env
        $masterPrivate =
            json_decode(env('MASTER_RSA_PRIVATE_KEY'), true);

        // Decrypt
        $decrypted = RSA::decrypt(
            $encryptedPrivateKey,
            $masterPrivate[0],
            $masterPrivate[1]
        );

        // Convert string → array
        return json_decode($decrypted, true);
    }

    public static function protectECCPrivateKey($privateKey)
    {
        $masterPublic =
            json_decode(env('MASTER_RSA_PUBLIC_KEY'), true);

        $privateKeyString = json_encode($privateKey);

        return RSA::encrypt(
            $privateKeyString,
            $masterPublic[0],
            $masterPublic[1]
        );
    }

    public static function unprotectECCPrivateKey($encryptedPrivateKey)
    {
        $masterPrivate =
            json_decode(env('MASTER_RSA_PRIVATE_KEY'), true);

        $decrypted = RSA::decrypt(
            $encryptedPrivateKey,
            $masterPrivate[0],
            $masterPrivate[1]
        );

        return json_decode($decrypted, true);
    }

    public static function generateECCKeys()
    {
        $private = random_int(2,100);

        $public = [
            $private,
            $private + 7
        ];

        return [
            'private' => $private,
            'public' => $public
        ];
    }

    public static function hash($msg)
    {
        return hash('sha256', $msg);
    }

    public static function sign($msg, $private)
    {
        return ECC::sign($msg, $private);
    }

    public static function verify($msg, $signature, $public)
    {
        return ECC::verify($msg, $signature, $public);
    }

}