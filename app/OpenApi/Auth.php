<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

class Auth
{
    #[OA\Post(
        path: '/api/auth/login',
        summary: 'Login',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['mail_address', 'password'],
                properties: [
                    new OA\Property(property: 'mail_address', type: 'string', format: 'email', example: 'admin@example.com'),
                    new OA\Property(property: 'password', type: 'string', example: 'password'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login success'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthorized'
            ),
        ]
    )]
    public function login()
    {
    }

    #[OA\Get(
        path: '/api/auth/me',
        summary: 'Current user',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me()
    {
    }

    #[OA\Post(
        path: '/api/auth/logout',
        summary: 'Logout',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Logout success'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function logout()
    {
    }

    #[OA\Post(
        path: '/api/auth/reset-password',
        summary: 'Reset Password',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['mail_address', 'password', 'new_password'],
                properties: [
                    new OA\Property(property: 'mail_address', type: 'string', format: 'email'),
                    new OA\Property(property: 'password', type: 'string'),
                    new OA\Property(property: 'new_password', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset success'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function resetPassword()
    {
    }

    #[OA\Post(
        path: '/api/auth/forgot-password',
        summary: 'Forgot Password',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['mail_address'],
                properties: [
                    new OA\Property(property: 'mail_address', type: 'string', format: 'email'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Forgot password success'),
        ]
    )]
    public function forgotPassword()
    {
    }

    #[OA\Post(
        path: '/api/auth/verify-email-change',
        summary: 'Verify Email Change',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['mail_address', 'token'],
                properties: [
                    new OA\Property(property: 'mail_address', type: 'string', format: 'email'),
                    new OA\Property(property: 'token', type: 'string'),
                    new OA\Property(property: 'password', type: 'string'),
                    new OA\Property(property: 'new_password', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Verify email success'),
        ]
    )]
    public function verifyEmailChange()
    {
    }
}
