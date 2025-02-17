<?php

namespace App\Http\Requests\Messages;

use App\Traits\ReplaceScript;
use Illuminate\Foundation\Http\FormRequest;

class MessageActionRequest extends FormRequest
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
            'text' => ['required', 'string', 'max:240'],
            'tags' => ['required', 'array', 'min:1'],
            'tags.*' => ['required', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'text' => $this->replaceScript($this->input('text', ''))
        ]);
    }
}
