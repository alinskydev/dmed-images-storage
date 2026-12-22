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
}
