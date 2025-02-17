<?php

namespace App\Http\Requests\Messages;

use App\Traits\ReplaceScript;
use Illuminate\Foundation\Http\FormRequest;

class FilterMessagesRequest extends FormRequest
{
    use ReplaceScript;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required', 'integer'],
            'author' => ['nullable', 'integer'],
            'created_at_from' => ['nullable', 'date', 'before:created_at_to'],
            'created_at_to' => ['nullable', 'date', 'after:created_at_from']
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'search' => $this->replaceScript($this->input('search', ''))
        ]);
    }
}
