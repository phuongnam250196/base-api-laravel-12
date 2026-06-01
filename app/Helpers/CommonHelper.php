<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class CommonHelper
{
    /**
     * addFieldCreateUpdate
     *
     * @param  object $data
     * @return array
     */
    public static function addFieldCreateUpdate(object $data): array
    {
        return collect($data)->transform(function ($item) {
            return array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        })->toArray();
    }

    /**
     * getParamRequest
     *
     * @param  Request $request
     * @return array
     */
    public function getParamRequest(Request $request): array
    {
        $search = data_get($request, 'search');
        $perPage = data_get($request, 'per_page');
        $orders = data_get($request, 'orders');
        $filters = data_get($request, 'filters');
        $all = data_get($request, 'all');

        return [$search, $orders, $filters, $perPage, $all];
    }
}
