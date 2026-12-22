<?php

namespace App\Base;

use App\Base\Model\ModelSafelyTrait;
use App\Helpers\ClassHelper;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static EloquentBuilder<static> query()
 * @method static EloquentBuilder<static> newQuery()
 *
 * @property class-string<Resource> $resourceClass
 */
class Model extends BaseModel
{
    use ModelSafelyTrait;

    public string $resourceClass = Resource::class;

    private static array $classProperties = [];

    public function __construct(array $attributes = [])
    {
        [$this->guarded, $this->hidden, $this->appends] = static::$classProperties[static::class] ??= [
            array_merge(['id', 'created_at', 'updated_at', 'deleted_at'], $this->guarded),
            array_merge(['deleted_at', 'pivot'], $this->hidden),
            array_merge(ClassHelper::uses($this, SoftDeletes::class) ? ['is_deleted'] : [], $this->appends),
        ];

        parent::__construct($attributes);
    }

    public function getIsDeletedAttribute(): bool
    {
        return (bool)$this->deleted_at;
    }

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format($this->dateFormat ?? 'Y-m-d H:i:s');
    }

    /**
     * @param class-string<EloquentBuilder>|null $builderClass
     */
    public function newEloquentBuilder($query, $builderClass = null)
    {
        $builderClass ??= EloquentBuilder::class;
        return new $builderClass($query);
    }

    protected function setKeysForSaveQuery($query)
    {
        parent::setKeysForSaveQuery($query);

        if ($userId = $this->getOriginal('user_id')) {
            $query->where($this->qualifyColumn('user_id'), $userId);
        }

        return $query;
    }
}
