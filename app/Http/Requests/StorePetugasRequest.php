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

    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('email')) {
            $merged['email'] = filled($this->input('email'))
                ? mb_strtolower(trim((string) $this->input('email')))
                : null;
        }

        foreach (['nama', 'bidang'] as $field) {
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
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'bidang' => ['required', 'string', 'max:80'],
            'status' => ['required', 'string', Rule::in(['Aktif', 'Nonaktif'])],
            'email' => ['nullable', 'email', 'max:120', 'unique:petugas,email'],
        ];
    }
}
