<?php

namespace Modules\Image\Observers;

use Modules\Image\Models\Image;

class ImageObserver
{
    public function creating(Image $model): void
    {
        $model->getService()->storeFile();
    }

    public function deleting(Image $model): void
    {
        $model->getService()->deleteFile();
    }
}
