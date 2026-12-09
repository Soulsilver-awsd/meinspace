<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesElement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreElementRequest extends FormRequest
{
    use ValidatesElement;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return $this->elementRules();
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->checkElementLimit($validator);
        });
    }

    public function validationAttributes(): array
    {
        return [
            'type' => 'tipo',
            'title' => 'título',
            'url' => 'URL',
        ];
    }
}
