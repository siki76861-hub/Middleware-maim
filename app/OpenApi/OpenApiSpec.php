<?php

namespace App\OpenAPI;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Builtin Middleware CRUD API',
    description: 'Laravel API project demonstrating built-in and custom middleware with Swagger'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Local server'
)]
#[OA\Tag(
    name: 'Middleware Demo',
    description: 'Routes demonstrating Laravel built-in middleware'
)]
#[OA\Tag(
    name: 'Custom Middleware',
    description: 'Routes demonstrating custom API key middleware'
)]
class OpenApiSpec
{
    #[OA\Get(
        path: '/api/ping',
        summary: 'Simple health check route',
        tags: ['Middleware Demo'],
        responses: [
            new OA\Response(response: 200, description: 'API working')
        ]
    )]
    public function ping(): void
    {
    }

    #[OA\Post(
        path: '/api/contact',
        summary: 'Throttle middleware demo',
        description: 'This route is rate limited using throttle middleware',
        tags: ['Middleware Demo'],
        responses: [
            new OA\Response(response: 200, description: 'Request accepted'),
            new OA\Response(response: 429, description: 'Too many requests')
        ]
    )]
    public function contact(): void
    {
    }

    #[OA\Get(
        path: '/api/signed-link',
        summary: 'Generate signed URL',
        tags: ['Middleware Demo'],
        responses: [
            new OA\Response(response: 200, description: 'Signed URL generated')
        ]
    )]
    public function signedLink(): void
    {
    }

    #[OA\Get(
        path: '/api/download-report',
        summary: 'Signed middleware demo',
        description: 'This route only works with a valid signed URL',
        tags: ['Middleware Demo'],
        responses: [
            new OA\Response(response: 200, description: 'Signed URL verified'),
            new OA\Response(response: 403, description: 'Invalid signature')
        ]
    )]
    public function downloadReport(): void
    {
    }

    #[OA\Get(
        path: '/api/custom-middleware-demo',
        summary: 'Custom middleware demo',
        description: 'This route requires a valid X-API-KEY header checked by custom middleware',
        tags: ['Custom Middleware'],
        parameters: [
            new OA\Parameter(
                name: 'X-API-KEY',
                description: 'Custom API key header',
                in: 'header',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'secret123')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Valid API key'),
            new OA\Response(response: 401, description: 'Unauthorized: invalid or missing API key')
        ]
    )]
    public function customMiddlewareDemo(): void
    {
    }
}
