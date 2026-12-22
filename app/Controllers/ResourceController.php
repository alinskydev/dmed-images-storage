<?php

namespace App\Controllers;

use App\Base\EloquentBuilder;
use App\Base\Filter;
use App\Base\Model;
use App\Base\Resource;
use Illuminate\Http\JsonResponse;

class ResourceController extends Controller
{
    /**
     * @param class-string<Resource> $resourceClass
     */
    public function __construct(
        public Model $model,
        protected ?Filter $filter = null,
        protected ?string $resourceClass = null,
    ) {
        $this->resourceClass ??= $this->model->resourceClass;
    }

    public function resolveRouteModel(string $value): Model
    {
        return $this->query()->where($this->model->getKeyName(), $value)->firstOrFail();
    }

    public function index(): JsonResponse
    {
        $paginator = $this->query()
            ->latest($this->model->getKeyName())
            ->paginate(perPage: min(max((int)request()->query('page_size', 20), 1), 100));

        return $this->resourceClass::collection($paginator)->response();
    }

    public function show(Model $model): JsonResponse
    {
        $response = $this->resourceClass::make($model);
        return response()->json($response);
    }

    public function delete(Model $model): JsonResponse
    {
        $model->delete();
        return $this->successResponse();
    }

    protected function query(): EloquentBuilder
    {
        $query = $this->model->query();
        return $this->filter ? $this->filter->process($query) : $query;
    }
}
