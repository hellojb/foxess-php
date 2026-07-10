<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Tests\Unit;

use Hellojb\Foxess\Auth\Signature;
use PHPUnit\Framework\TestCase;

class SignatureTest extends TestCase
{
    public function test_generates_correct_md5_signature(): void
    {
        $path = '/op/v0/device/list';
        $token = 'test-api-key';
        $timestamp = 1234567890000;

        $expected = md5($path . "\r\n" . $token . "\r\n" . $timestamp);

        $this->assertSame($expected, Signature::generate($path, $token, $timestamp));
    }
}