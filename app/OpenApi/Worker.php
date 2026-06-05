<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

class Worker
{
    #[OA\Get(
        path: '/api/workers',
        summary: 'Get list of workers',
        tags: ['Worker'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search by worker code', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Items per page',
                schema: new OA\Schema(type: 'integer', default: 15)
            ),
            new OA\Parameter(name: 'page', in: 'query', description: 'Current page', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(
                name: 'all',
                in: 'query',
                description: 'Get all items without pagination',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer'),
                                    new OA\Property(property: 'user_id', type: 'integer'),
                                    new OA\Property(property: 'company_id', type: 'integer'),
                                    new OA\Property(property: 'name', type: 'string'),
                                    new OA\Property(property: 'date_of_birth', type: 'string', format: 'date'),
                                    new OA\Property(property: 'post_code', type: 'string'),
                                    new OA\Property(property: 'prefecture', type: 'string'),
                                    new OA\Property(property: 'address_1', type: 'string'),
                                    new OA\Property(property: 'address_2', type: 'string'),
                                    new OA\Property(property: 'expiry_of_stay', type: 'string', format: 'date'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                ]
                            )
                        ),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'total_page', type: 'integer', example: 1),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total', type: 'integer', example: 10),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 500, description: 'Internal Server Error'),
        ]
    )]
    public function list()
    {
    }
}
