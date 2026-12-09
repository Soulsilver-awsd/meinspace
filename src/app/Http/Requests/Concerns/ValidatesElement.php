<?php

namespace App\Http\Requests\Concerns;

use App\Enums\ElementType;
use Closure;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ValidatesElement
{
    /**
     * @return array<string, mixed>
     */
    public function elementRules(): array
    {
        return [
            'type' => ['required', Rule::enum(ElementType::class)],
            'title' => ['nullable', 'required_if:type,generic', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
                if (! $this->isAllowedUrl((string) $value)) {
                    $fail('The URL must use http or https (or mailto: for the email type).');
                }
            }],
        ];
    }

    protected function isAllowedUrl(string $url): bool
    {
        if ($this->input('type') === ElementType::Email->value && str_starts_with($url, 'mailto:')) {
            return filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL) !== false;
        }

        $parts = parse_url($url);

        return isset($parts['scheme'], $parts['host'])
            && in_array(strtolower($parts['scheme']), ['http', 'https'], true);
    }

    protected function checkElementLimit(Validator $validator): void
    {
        $isUpdate = $this->route('element') !== null;

        if (! $isUpdate && $this->user()
            && $this->user()->elements()->count() >= (int) config('meinspace.max_elements', 7)) {
            $validator->errors()->add('url', 'You have reached the maximum of '.config('meinspace.max_elements', 7).' elements.');
        }
    }
}
