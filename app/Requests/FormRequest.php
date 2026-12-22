<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;

class FormRequest extends BaseFormRequest
{
    public array $validatedData;

    protected array $defaults = [];

    protected function passedValidation(): void
    {
        parent::passedValidation();

        if (method_exists($this, 'additionalValidation')) {
            $this->additionalValidation();

            if ($this->validator->errors()->messages()) {
                $this->failedValidation($this->validator);
            }
        }

        $this->validatedData = $this->validated();

        foreach ($this->defaults as $field => $value) {
            data_fill($this->validatedData, $field, $value);
        }
    }
}
