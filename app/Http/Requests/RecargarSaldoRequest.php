<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecargarSaldoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ya está protegido por el middleware 'auth' en las rutas
    }

    public function rules(): array
    {
        return [
            'monto' => ['required', 'numeric', 'min:1', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'monto.required' => 'Debes ingresar un monto para recargar.',
            'monto.numeric' => 'El monto debe ser un número.',
            'monto.min' => 'El monto mínimo de recarga es $1.',
            'monto.max' => 'El monto máximo de recarga es $10,000.',
        ];
    }
}