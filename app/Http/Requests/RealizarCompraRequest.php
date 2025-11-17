<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RealizarCompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente' => ['required', 'array'],
            'cliente.nome' => ['required', 'string', 'max:255'],
            'cliente.email' => ['required', 'email', 'max:255'],
            'cartao' => ['required', 'array'],
            'cartao.numero' => ['required', 'digits:16'],
            'cartao.cvv' => ['required', 'digits_between:3,4'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'integer', 'exists:products,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1'],
        ];
    }
}