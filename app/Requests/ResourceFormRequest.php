<?php

namespace App\Requests;

use App\Base\Model;

class ResourceFormRequest extends FormRequest
{
    public Model $model;

    public function __construct()
    {
        parent::__construct();

        $this->model ??= request()->route('model') ?? request()->route()->controller->model;
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if ($this->updated_at && $this->model->exists && $this->updated_at !== $this->model->updated_at) {
            abort(409, __('The data has been changed by another user. Refresh the page to see the changes.'));
        }
    }
}
