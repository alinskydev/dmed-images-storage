<?php

namespace Http\Client\Image\Controllers;

use App\Controllers\ResourceController;
use App\Helpers\Controller\ControllerStreamHelper;
use Http\Client\Image\Filters\ImageFilter;
use Http\Client\Image\Requests\ImageRequest;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Models\Image;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageController extends ResourceController
{
    public function __construct()
    {
        parent::__construct(
            model: new Image(),
            filter: new ImageFilter(),
            formRequestClass: ImageRequest::class,
        );
    }

    public function download(Image $model): StreamedResponse
    {
        $name = pathinfo($model->original_name, PATHINFO_FILENAME) . '.webp';
        $path = Storage::path($model->path);

        return ControllerStreamHelper::download(
            name: $name,
            path: $path,
            headers: ['Content-Type' => 'image/webp'],
        );
    }
}
