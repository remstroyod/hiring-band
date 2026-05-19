<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Exceptions\WordPressApiException;
use App\Services\WordPressService;
use Illuminate\Console\Command;

class CreateWordPressDraft extends Command
{
    protected $signature = 'wp:create-draft
        {site     : WordPress site base URL (e.g. https://example.com)}
        {username : WordPress username}
        {password : WordPress password or application password}
        {--title=  : Post title (defaults to "Test Draft Post")}
        {--content= : Post content (defaults to placeholder text)}';

    protected $description = 'Create a draft post on a WordPress site via the REST API';

    public function handle(): int
    {
        $service = new WordPressService(
            siteUrl: $this->argument('site'),
            username: $this->argument('username'),
            password: $this->argument('password'),
        );

        $title   = $this->option('title')   ?: 'Test Draft Post';
        $content = $this->option('content') ?: 'This post was created via the WordPress REST API.';

        try {
            $postId = $service->createDraft($title, $content);

            $this->info("Draft created successfully. Post ID: {$postId}");

            return self::SUCCESS;
        } catch (WordPressApiException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
