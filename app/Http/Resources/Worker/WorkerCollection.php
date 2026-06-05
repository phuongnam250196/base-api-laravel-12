<?php

namespace App\Http\Resources\Worker;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class WorkerCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paginator = $this->resource;
        $baseData = ['data' => WorkerResource::collection($paginator)];

        if ($request->boolean('all')) return $baseData;
        return [
            ...$baseData,
            'pagination' => [
                'per_page' => $paginator->perPage(),
                'total_page' => $paginator->lastPage(),
                'current_page' => $paginator->currentPage(),
                'total' => $paginator->total(),
            ],
        ];
    }
}
