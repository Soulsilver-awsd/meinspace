<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesElement;
use Illuminate\Foundation\Http\FormRequest;

class UpdateElementRequest extends FormRequest
{
    use ValidatesElement;

    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->can('update', $this->route('element'));
    }

    public function rules(): array
    {
        return $this->elementRules();
    }
}
