<?php

namespace App\Base\EloquentBuilder;

use App\Base\EloquentBuilder;

/**
 * @mixin EloquentBuilder
 */
trait EloquentBuilderFilterByUserTrait
{
    public function filterByUser(string $field): static
    {
        return $this->where($field, user()->id);
    }

    public function filterByCreator(string|array $fields = 'creator_id'): static
    {
        return $this->where(function ($query) use ($fields) {
            foreach ((array)$fields as $field) {
                $query->orWhere($field, user()->id);
            }
        });
    }
}
