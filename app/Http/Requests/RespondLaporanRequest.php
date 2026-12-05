<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RespondLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $laporan = $this->route('laporan');

        return $this->user()?->can('respond', $laporan) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => strtolower((string) $this->input('status')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(['pending', 'proses', 'selesai', 'ditolak'])],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
            'petugas_responder' => ['nullable', 'string', 'max:120'],
            'foto_selesai' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_foto_selesai' => ['nullable', 'boolean'],
        ];
    }
}
