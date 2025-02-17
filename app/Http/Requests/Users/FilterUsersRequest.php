<?php

namespace App\Http\Requests\Users;

use App\Traits\ReplaceScript;
use Illuminate\Foundation\Http\FormRequest;

class FilterUsersRequest extends FormRequest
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
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'search' => $this->replaceScript($this->input('search', ''))
        ]);
    }
}
