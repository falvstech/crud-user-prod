<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'descricao' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do produto e obrigatorio.',
            'preco.required' => 'O preco e obrigatorio.',
            'preco.numeric' => 'O preco deve ser um numero.',
            'preco.min' => 'O preco deve ser no minimo R$ 0,01.',
        ];
    }
}
