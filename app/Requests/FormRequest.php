<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;

class FormRequest extends BaseFormRequest
{
    public array $validatedData;

    protected array $defaults = [];

    public function attributes(): array
    {
        $attributes = array_keys($this->rules());
        $attributes = array_combine($attributes, $attributes);

        return array_map(fn($value) => __("fields.$value"), $attributes);
    }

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
