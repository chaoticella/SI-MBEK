<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKambingRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'id_kandang'    => 'required|exists:kandang,id_kandang',
            'jenis_ras'     => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:jantan,betina',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'status_ternak' => 'required|in:indukan,anakan',
            'status_aktif'  => 'nullable|boolean',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'id_kandang.required'          => 'Kandang wajib dipilih.',
            'id_kandang.exists'            => 'Kandang yang dipilih tidak ditemukan.',
            'jenis_ras.required'           => 'Jenis/ras wajib diisi.',
            'jenis_ras.max'                => 'Jenis/ras maksimal 50 karakter.',
            'jenis_kelamin.required'       => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'             => 'Jenis kelamin harus jantan atau betina.',
            'tanggal_lahir.date'           => 'Tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'status_ternak.required'       => 'Status wajib dipilih.',
            'status_ternak.in'             => 'Status harus indukan atau anakan.',
        ];
    }
}
