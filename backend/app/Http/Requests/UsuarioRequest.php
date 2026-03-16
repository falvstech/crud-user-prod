<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('usuario')?->id;

        $rules = [
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ],
        ];

        if ($this->isMethod('POST')) {
            $rules['senha'] = 'required|string|min:6';
        } else {
            $rules['senha'] = 'nullable|string|min:6';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome e obrigatorio.',
            'cpf.required' => 'O CPF e obrigatorio.',
            'cpf.regex' => 'O CPF deve estar no formato 000.000.000-00.',
            'email.required' => 'O email e obrigatorio.',
            'email.email' => 'O email deve ser valido.',
            'email.unique' => 'Este email ja esta em uso.',
            'senha.required' => 'A senha e obrigatoria.',
            'senha.min' => 'A senha deve ter no minimo 6 caracteres.',
        ];
    }
}
