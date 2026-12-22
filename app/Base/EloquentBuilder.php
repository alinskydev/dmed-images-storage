<?php

namespace App\Base;

use App\Base\EloquentBuilder\EloquentBuilderFilterByUserTrait;
use Illuminate\Database\Eloquent\Builder;

/**
 * @template TModel of Model
 * @extends Builder<TModel>
 */
class EloquentBuilder extends Builder
{
    use EloquentBuilderFilterByUserTrait;

    public function whereLower(string $field, string $value): static
    {
        $field = str_replace(["'", '->>'], ['', '->'], $field);
        $field = $this->getQuery()->getGrammar()->wrap($field);

        return $this->whereRaw("LOWER({$field}) = LOWER(?)", [$value]);
    }
}
