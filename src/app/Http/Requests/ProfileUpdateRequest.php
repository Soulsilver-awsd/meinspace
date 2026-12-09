<?php

namespace App\Http\Requests;

use App\Models\Background;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $reserved = config('meinspace.reserved_slugs', []);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'slug' => [
                'nullable',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique(User::class)->ignore($this->user()->id),
                function (string $attribute, mixed $value, Closure $fail) use ($reserved): void {
                    if (is_string($value) && in_array(strtolower($value), $reserved, true)) {
                        $fail('Ese slug está reservado.');
                    }
                },
            ],
            'bio' => ['nullable', 'string', 'max:280'],
            'background_id' => ['nullable', Rule::exists(Background::class, 'id')],
            'avatar' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2000,max_height=2000',
            ],
        ];
    }
}
