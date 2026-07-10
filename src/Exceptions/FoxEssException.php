<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Exceptions;

use Exception;

class FoxEssException extends Exception
{
    public static function fromResponse(array $response): self
    {
        $message = $response['message'] ?? 'Unknown FoxESS API error';
        $code = (int) ($response['errno'] ?? 0);
        return new self($message, $code);
    }
}