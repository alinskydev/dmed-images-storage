<?php

namespace App\Base;

use Illuminate\Database\Eloquent\Model as BaseModel;

/**
 * @method static EloquentBuilder<static> query()
 * @method static EloquentBuilder<static> newQuery()
 *
 * @property class-string<Resource> $resourceClass
 */
class Model extends BaseModel
{
    public string $resourceClass = Resource::class;

    private static array $classProperties = [];

    public function __construct(array $attributes = [])
    {
        [$this->guarded, $this->hidden] = static::$classProperties[static::class] ??= [
            array_merge(['id', 'created_at', 'updated_at'], $this->guarded),
            array_merge(['pivot'], $this->hidden),
        ];

        parent::__construct($attributes);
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
