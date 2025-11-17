<?php

namespace App\Http\Requests;

use App\Enums\RegraUsuarioEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalvarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario')?->id;

        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuarioId),
            ],
            'password' => [$this->isMethod('post') ? 'required' : 'sometimes', 'string', 'min:6'],
            'role' => ['required', Rule::in(RegraUsuarioEnum::todos())],
        ];
    }
}