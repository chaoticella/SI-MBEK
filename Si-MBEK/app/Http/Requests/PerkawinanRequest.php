<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerkawinanRequest extends FormRequest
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
            'tanggal_kawin' => ['required', 'date'],
            'pejantan_id' => [
                'required',
                Rule::exists('kambing', 'id_kambing')->where('jenis_kelamin', 'jantan'),
                'different:indukan_id',
            ],
            'indukan_id' => [
                'required',
                Rule::exists('kambing', 'id_kambing')->where('jenis_kelamin', 'betina'),
            ],
            'estimasi_melahirkan' => ['nullable', 'date', 'after_or_equal:tanggal_kawin'],
            'jumlah_anak_lahir' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'tanggal_kawin.required' => 'Tanggal kawin wajib diisi.',
            'tanggal_kawin.date' => 'Tanggal kawin tidak valid.',
            'pejantan_id.required' => 'Pejantan wajib dipilih.',
            'pejantan_id.exists' => 'Pejantan yang dipilih harus kambing jantan yang terdaftar.',
            'pejantan_id.different' => 'Pejantan dan indukan tidak boleh sama.',
            'indukan_id.required' => 'Indukan wajib dipilih.',
            'indukan_id.exists' => 'Indukan yang dipilih harus kambing betina yang terdaftar.',
            'estimasi_melahirkan.date' => 'Estimasi melahirkan tidak valid.',
            'estimasi_melahirkan.after_or_equal' => 'Estimasi melahirkan tidak boleh sebelum tanggal kawin.',
            'jumlah_anak_lahir.integer' => 'Jumlah anak lahir harus berupa angka.',
            'jumlah_anak_lahir.min' => 'Jumlah anak lahir tidak boleh negatif.',
        ];
    }
}
