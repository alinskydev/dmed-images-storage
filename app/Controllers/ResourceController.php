<?php

namespace App\Controllers;

use App\Base\EloquentBuilder;
use App\Base\Filter;
use App\Base\Model;
use App\Base\Resource;
use App\Helpers\ClassHelper;
use App\Helpers\RequestHelper;
use App\Requests\ResourceFormRequest;
use Illuminate\Contracts\Validation\ValidatesWhenResolved;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;

class ResourceController extends Controller
{
    /**
     * @param class-string<Resource> $resourceClass
     * @param class-string<ResourceFormRequest> $formRequestClass
     */
    public function __construct(
        public Model $model,
        protected ?Filter $filter = null,
        protected ?string $resourceClass = null,
        protected ?string $formRequestClass = null,
    ) {
        $this->resourceClass ??= $this->model->resourceClass;

        $this->middleware(function ($request, $next) {
            if ($this->formRequestClass !== null) {
                app()->bind(ValidatesWhenResolved::class, $this->formRequestClass);
            }

            return $next($request);
        });
    }

    public function resolveRouteModel(string $value): Model
    {
        return $this->query()->where($this->model->getKeyName(), $value)->firstOrFail();
    }

    public function index(): JsonResponse
    {
        $paginator = $this->query()
            ->orderByDesc($this->model->getKeyName())
            ->paginate(
                perPage: RequestHelper::pageSize(),
                page: RequestHelper::page(),
            );

        return $this->resourceClass::collection($paginator)->response();
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->query()->findOrFail($id);

        $response = $this->resourceClass::make($model);
        return response()->json($response);
    }

    /**
     * @param ResourceFormRequest $request
     */
    public function create(ValidatesWhenResolved $request): JsonResponse
    {
        $request->model->safelySave($request->validatedData);
        $request->model->unsetRelations();

        $response = $this->resourceClass::make($request->model);
        return response()->json($response);
    }

    /**
     * @param ResourceFormRequest $request
     */
    public function update(ValidatesWhenResolved $request): JsonResponse
    {
        $request->model->safelySave($request->validatedData);
        $request->model->unsetRelations();

        $response = $this->resourceClass::make($request->model);
        return response()->json($response);
    }

    public function delete(Model $model): JsonResponse
    {
        $model->safelyDelete();
        return $this->successResponse();
    }

    public function restore(int $id): JsonResponse
    {
        if (!ClassHelper::uses($this->model, SoftDeletes::class)) {
            throw new \Exception('Model doesn\'t use soft delete trait');
        }

        $this->query()->onlyTrashed()->findOrFail($id)->safelyRestore();
        return $this->successResponse();
    }

    protected function query(): EloquentBuilder
    {
        $query = $this->model->query();
        return $this->filter ? $this->filter->process($query) : $query;
    }
}
