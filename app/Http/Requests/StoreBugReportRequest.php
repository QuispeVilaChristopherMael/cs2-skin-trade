<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBugReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_email' => ['required', 'email', 'max:150'],
            'reporter_phone' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Debes ingresar tu nombre.',
            'reporter_email.required' => 'Debes ingresar un email.',
            'reporter_email.email' => 'Ingresa un email válido.',
            'title.required' => 'Debes ingresar un título breve del problema.',
            'description.required' => 'Debes describir el problema.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
        ];
    }
}