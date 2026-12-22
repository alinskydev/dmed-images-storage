<?php

namespace Modules\Image\Observers;

use Modules\Image\Jobs\CompressImageJob;
use Modules\Image\Models\Image;

class ImageObserver
{
    public function creating(Image $model): void
    {
        $model->getService()->storeSource();
    }

    public function created(Image $model): void
    {
        dispatch(new CompressImageJob($model->id));
    }

    public function deleting(Image $model): void
    {
        $model->getService()->deleteFiles();
    }
}
