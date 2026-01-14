<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreDokterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Opsi 1: Langsung cek role
        return auth()->check() && auth()->user()->role === 'admin';

        // Opsi 2: Gunakan Gate jika sudah setup
        // return Gate::allows('admin-access');

        // Opsi 3: Untuk testing, return true dulu
        // return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'poli_id' => ['required', 'exists:polis,id'],
            'hari_praktek' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama dokter harus diisi',
            'nama.max' => 'Nama dokter maksimal 100 karakter',

            'poli_id.required' => 'Poli harus dipilih',
            'poli_id.exists' => 'Poli yang dipilih tidak valid',

            'hari_praktek.required' => 'Hari praktek harus dipilih',
            'hari_praktek.in' => 'Hari praktek tidak valid. Pilih: Senin, Selasa, Rabu, Kamis, Jumat, atau Sabtu',

            'jam_mulai.required' => 'Jam mulai harus diisi',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid. Gunakan format HH:MM',

            'jam_selesai.required' => 'Jam selesai harus diisi',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid. Gunakan format HH:MM',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nama' => 'Nama Dokter',
            'poli_id' => 'Poli',
            'hari_praktek' => 'Hari Praktek',
            'jam_mulai' => 'Jam Mulai',
            'jam_selesai' => 'Jam Selesai',
        ];
    }
}