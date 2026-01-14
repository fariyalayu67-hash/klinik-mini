<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePoliRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Cek login
        if (!auth()->check()) {
            return false;
        }

        // Cek role admin
        $user = auth()->user();
        return isset($user->role) && $user->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Untuk update, ignore current record
        $poliId = $this->route('poli') ? $this->route('poli')->id : null;

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                'unique:polis,nama,' . $poliId . ',id'
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama poli harus diisi',
            'nama.unique' => 'Nama poli sudah ada',
            'nama.max' => 'Nama poli maksimal 100 karakter',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter',
        ];
    }
}