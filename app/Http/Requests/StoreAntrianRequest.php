<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAntrianRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'dokter_id' => ['required', 'exists:dokters,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'keluhan' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'dokter_id.required' => 'Pilih dokter terlebih dahulu',
            'dokter_id.exists' => 'Dokter tidak ditemukan',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan harus diisi',
            'tanggal_kunjungan.date' => 'Format tanggal tidak valid',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal tidak boleh di masa lalu',
            'keluhan.required' => 'Keluhan harus diisi',
            'keluhan.min' => 'Keluhan minimal 10 karakter',
            'keluhan.max' => 'Keluhan maksimal 500 karakter',
        ];
    }
}