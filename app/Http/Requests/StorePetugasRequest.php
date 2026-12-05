<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePetugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'bidang' => ['required', 'string', 'max:80'],
            'status' => ['required', 'string', Rule::in(['Aktif', 'Nonaktif'])],
            'email' => ['nullable', 'email', 'max:120', 'unique:petugas,email'],
        ];
    }
}
