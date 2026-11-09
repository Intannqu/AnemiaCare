<?php

namespace App\Http\Requests;

use App\Models\InformasiAnemia;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InformasiAnemiaRequest extends FormRequest {
    /**
     * Akses dibatasi oleh middleware admin pada route
     */
    public function authorize(): bool {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif')]);
    }

    /**
     * @return array<string, ValidationRule|list<mixed>|string>
     */
    public function rules(): array {
        return [
            'kategori' => ['required', Rule::in(array_keys(InformasiAnemia::KATEGORI))],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'ikon' => ['nullable', 'string', 'max:16'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'aktif' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array {
        return [
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'judul.required' => 'Judul informasi wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi informasi wajib diisi.',
            'deskripsi.max' => 'Deskripsi maksimal 5000 karakter.',
            'ikon.max' => 'Ikon maksimal 16 karakter.',
            'urutan.integer' => 'Urutan harus berupa angka.',
            'urutan.min' => 'Urutan tidak boleh negatif.',
            'urutan.max' => 'Urutan maksimal 999.',
        ];
    }
}