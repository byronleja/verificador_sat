<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerificadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ya no pedimos solicitante aquí
            'email' => ['required', 'email', 'max:255'],
            'nits'  => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El correo es obligatorio.',
            'email.email'    => 'Debe ingresar un correo válido.',
            'nits.required'  => 'Debe ingresar al menos un NIT.',
        ];
    }
}
