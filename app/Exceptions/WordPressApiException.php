<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class WordPressApiException extends RuntimeException
{
    private function __construct(string $message)
    {
        parent::__construct($message);
    }

    public static function connectionFailed(string $siteUrl, string $reason): self
    {
        return new self("Cannot connect to '{$siteUrl}': {$reason}");
    }

    public static function authenticationFailed(): self
    {
        return new self('Authentication failed: invalid username or password.');
    }

    public static function permissionDenied(): self
    {
        return new self('Permission denied: the user does not have permission to create posts.');
    }

    public static function apiNotFound(string $endpoint): self
    {
        return new self("WordPress REST API not found at '{$endpoint}'. Ensure the REST API is enabled on the site.");
    }

    public static function apiError(int $statusCode, string $message): self
    {
        return new self("API error [{$statusCode}]: {$message}");
    }
}
