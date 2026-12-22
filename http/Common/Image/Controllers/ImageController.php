<?php

namespace Http\Common\Image\Controllers;

use App\Controllers\Controller;
use App\Helpers\Controller\ControllerStreamHelper;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Models\Image;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageController extends Controller
{
    public function file(Image $model): StreamedResponse
    {
        $name = pathinfo($model->original_name, PATHINFO_FILENAME) . '.webp';
        $path = Storage::path($model->path);

        return ControllerStreamHelper::download(
            name: $name,
            path: $path,
            headers: [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'private, max-age=900',
            ],
        );
    }
}
