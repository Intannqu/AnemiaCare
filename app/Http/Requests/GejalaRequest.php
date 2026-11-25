<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GejalaRequest extends FormRequest
{
    /**
     * Akses dibatasi oleh middleware admin pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama' => trim((string) $this->input('nama')),
            'deskripsi' => trim((string) $this->input('deskripsi')),
            'aktif' => $this->has('aktif') ? $this->boolean('aktif') : true,
        ]);
    }

    /**
     * @return array<string, ValidationRule|list<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'required', 'string', 'max:120',
                Rule::unique('gejala', 'nama')->ignore($this->route('gejala')),
            ],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'aktif' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama gejala wajib diisi.',
            'nama.max' => 'Nama gejala maksimal 120 karakter.',
            'nama.unique' => 'Nama gejala sudah ada.',
            'deskripsi.required' => 'Deskripsi gejala wajib diisi.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ];
    }
}
