<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\WordPressApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class WordPressService
{
    private const API_POSTS_PATH = '/wp-json/wp/v2/posts';
    private const REQUEST_TIMEOUT = 15;

    public function __construct(
        private readonly string $siteUrl,
        private readonly string $username,
        private readonly string $password,
    ) {}

    /**
     * Create a draft post on the WordPress site via the REST API.
     *
     * @throws WordPressApiException
     */
    public function createDraft(string $title, string $content): int
    {
        try {
            $response = Http::timeout(self::REQUEST_TIMEOUT)
                ->withBasicAuth($this->username, $this->password)
                ->post($this->postsEndpoint(), [
                    'title'   => $title,
                    'content' => $content,
                    'status'  => 'draft',
                ]);
        } catch (ConnectionException $e) {
            throw WordPressApiException::connectionFailed($this->siteUrl, $e->getMessage());
        }

        return match (true) {
            $response->status() === 401 => throw WordPressApiException::authenticationFailed(),
            $response->status() === 403 => throw WordPressApiException::permissionDenied(),
            $response->status() === 404 => throw WordPressApiException::apiNotFound($this->postsEndpoint()),
            $response->failed()         => throw WordPressApiException::apiError(
                                               $response->status(),
                                               $response->json('message') ?? $response->body(),
                                           ),
            default => (int) $response->json('id'),
        };
    }

    private function postsEndpoint(): string
    {
        return rtrim($this->siteUrl, '/') . self::API_POSTS_PATH;
    }
}
