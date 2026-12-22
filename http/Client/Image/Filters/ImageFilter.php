<?php

namespace Http\Client\Image\Filters;

use App\Base\Filter;
use Illuminate\Database\Eloquent\Builder;

class ImageFilter extends Filter
{
    public function process(Builder $query): Builder
    {
        return $query->filterByUser('user_id');
    }
}
