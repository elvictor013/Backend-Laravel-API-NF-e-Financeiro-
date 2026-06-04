<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadNotaFiscalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'xml' => [
                'required',
                'file',
                'mimes:xml,text',
                'max:2048',
            ],
        ];
    }
    public function messages()
    {
        return [
            'xml.required' => 'O campo XML é obrigatório.',
            'xml.file' => 'O campo XML deve ser um arquivo.',
            'xml.mimes' => 'O campo XML deve ser um arquivo XML.',
            'xml.max' => 'O campo XML deve ter no máximo 2MB.',
        ];
    }
}
