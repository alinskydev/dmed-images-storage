<?php

namespace Http\Client\Image\Requests;

use App\Helpers\Validation\ValidationFileRulesHelper;
use App\Requests\ResourceFormRequest;
use Illuminate\Support\Arr;
use Modules\Image\Models\Image;

/**
 * @property Image $model
 */
class ImageRequest extends ResourceFormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', ...ValidationFileRulesHelper::image()],
        ];
    }

    protected function passedValidation(): void
    {
        parent::passedValidation();

        $this->model->file = Arr::pull($this->validatedData, 'file');
    }
}
