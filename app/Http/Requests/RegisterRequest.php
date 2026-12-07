<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('email')) {
            $merged['email'] = mb_strtolower(trim((string) $this->input('email')));
        }

        foreach (['nik', 'nama', 'phone', 'kelurahan', 'rt_rw'] as $field) {
            if ($this->has($field)) {
                $merged[$field] = trim((string) $this->input($field));
            }
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'rt_rw' => ['required', 'string', 'max:50'],
        ];
    }
}
