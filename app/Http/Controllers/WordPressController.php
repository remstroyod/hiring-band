<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\WordPressApiException;
use App\Http\Requests\CreateDraftRequest;
use App\Services\WordPressService;
use App\Traits\HttpResponses;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class WordPressController extends Controller
{
    use HttpResponses;

    /**
     * Create a draft post on the specified WordPress site.
     *
     * POST /api/wordpress/drafts
     *
     * Request body:
     *   site     - WordPress site base URL
     *   username - WordPress username
     *   password - WordPress password or application password
     *   title    - (optional) post title
     *   content  - (optional) post content
     */
    public function store(CreateDraftRequest $request): JsonResponse
    {
        $service = new WordPressService(
            siteUrl: $request->input('site'),
            username: $request->input('username'),
            password: $request->input('password'),
        );

        $title   = $request->input('title', 'Test Draft Post');
        $content = $request->input('content', 'This post was created via the WordPress REST API.');

        try {
            $postId = $service->createDraft($title, $content);

            return $this->success(
                data: ['post_id' => $postId],
                message: 'Draft created successfully.',
                code: Response::HTTP_CREATED,
            );
        } catch (WordPressApiException $e) {
            return $this->wordPressError($e);
        }
    }

    private function wordPressError(WordPressApiException $e): JsonResponse
    {
        $statusCode = match (true) {
            str_contains($e->getMessage(), 'Authentication failed') => Response::HTTP_UNAUTHORIZED,
            str_contains($e->getMessage(), 'Permission denied')     => Response::HTTP_FORBIDDEN,
            str_contains($e->getMessage(), 'not found')             => Response::HTTP_NOT_FOUND,
            str_contains($e->getMessage(), 'Cannot connect')        => Response::HTTP_BAD_GATEWAY,
            default                                                  => Response::HTTP_UNPROCESSABLE_ENTITY,
        };

        return $this->error(
            data: [],
            message: $e->getMessage(),
            code: $statusCode,
        );
    }
}
