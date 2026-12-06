<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerkawinanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_kawin' => ['required', 'date', 'before_or_equal:today'],

            'id_pejantan' => [
                'required',
                'integer',
                Rule::exists('kambing', 'id_kambing')->where('jenis_kelamin', 'jantan'),
                'different:id_betina',
            ],

            'id_betina' => [
                'required',
                'integer',
                Rule::exists('kambing', 'id_kambing')->where('jenis_kelamin', 'betina'),
            ],

            'tanggal_melahirkan' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_kawin',
                'before_or_equal:today',
                'required_with:litter_size',
            ],

            'litter_size' => [
                'nullable',
                'integer',
                'min:1',
                'max:10',
                'required_with:tanggal_melahirkan',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_kawin.required' => 'Tanggal kawin wajib diisi.',
            'tanggal_kawin.date' => 'Tanggal kawin tidak valid.',
            'tanggal_kawin.before_or_equal' => 'Tanggal kawin tidak boleh melebihi hari ini.',
            'id_pejantan.required' => 'Pejantan wajib dipilih.',
            'id_pejantan.exists' => 'Pejantan yang dipilih harus kambing jantan yang terdaftar.',
            'id_pejantan.different' => 'Pejantan dan betina tidak boleh sama.',
            'id_betina.required' => 'Betina/indukan wajib dipilih.',
            'id_betina.exists' => 'Betina yang dipilih harus kambing betina yang terdaftar.',
            'tanggal_melahirkan.date' => 'Tanggal melahirkan tidak valid.',
            'tanggal_melahirkan.after_or_equal' => 'Tanggal melahirkan tidak boleh sebelum tanggal kawin.',
            'tanggal_melahirkan.before_or_equal' => 'Tanggal melahirkan tidak boleh melebihi hari ini.',
            'tanggal_melahirkan.required_with' => 'Tanggal melahirkan wajib diisi jika litter size diisi.',
            'litter_size.integer' => 'Litter size harus berupa angka.',
            'litter_size.min' => 'Litter size minimal 1 ekor.',
            'litter_size.max' => 'Litter size maksimal 10 ekor.',
            'litter_size.required_with' => 'Litter size wajib diisi jika tanggal melahirkan diisi.',
        ];
    }
}
