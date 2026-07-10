<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Auth;

class Signature
{
    public static function generate(string $path, string $token, int $timestamp): string
    {
        $stringToSign = $path . "\r\n" . $token . "\r\n" . $timestamp;
        return md5($stringToSign);
    }
}