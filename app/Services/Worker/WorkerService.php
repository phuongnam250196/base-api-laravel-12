<?php

namespace App\Services\Worker;

use App\Models\Worker;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;

class WorkerService extends BaseService
{
    protected $searchables = [
        'code',
    ];

    protected $filterables = [
        'id' => 'filterById',
    ];

    /**
     * filterById
     *
     * @param  Builder $query
     * @param  array $filter
     * @return Builder
     */
    protected function filterById(Builder $query, array $filter): Builder
    {
        if (!$filter['data']) {
            return $query;
        }

        return $query->where('id', $filter['data']);
    }

    /**
     * makeNewQuery
     *
     * @return Builder
     */
    public function makeNewQuery(): Builder
    {
        return Worker::with('company');
    }
}
