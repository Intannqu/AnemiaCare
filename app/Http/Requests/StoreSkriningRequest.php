<?php

namespace App\Http\Requests;

use App\Models\Screening;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSkriningRequest extends FormRequest
{
    /**
     * Skrining terbuka untuk pengunjung tanpa login.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|list<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'tambahan' => ['nullable', 'array'],
            'tambahan.*' => ['in:Ya,Tidak'],
        ];

        foreach (array_keys(Screening::LABEL_GEJALA) as $symptom) {
            $rules[$symptom] = ['required', 'in:Ya,Tidak'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        ];
    }
}
