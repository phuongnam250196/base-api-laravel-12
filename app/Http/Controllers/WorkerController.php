<?php

namespace App\Http\Controllers;

use App\Http\Resources\Worker\WorkerCollection;
use App\Services\Worker\WorkerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkerController extends BaseController
{
    /**
     * AuthController constructor.
     */
    public function __construct()
    {
        $this->middleware($this->authMiddleware());
    }

    /**
     * list
     *
     * @param  Request $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = WorkerService::getInstance()->data(...$this->getParams($request));
        return $this->sendResponse(new WorkerCollection($data));
    }
}
