<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KandangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kandangId = $this->route('kandang')?->id_kandang;

        return [
            'blok_kandang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kandang', 'blok_kandang')->ignore($kandangId, 'id_kandang'),
            ],
            'kapasitas_maksimal' => ['required', 'integer', 'min:1', 'max:1000'],
            'kategori' => ['required', Rule::in(['jantan', 'betina', 'isolasi'])],
        ];
    }

    public function messages(): array
    {
        return [
            'blok_kandang.required' => 'Nama/Nomor blok kandang wajib diisi.',
            'blok_kandang.max' => 'Nama blok kandang maksimal 50 karakter.',
            'blok_kandang.unique' => 'Blok kandang ini sudah terdaftar di sistem.',
            'kapasitas_maksimal.required' => 'Kapasitas maksimal kandang wajib diisi.',
            'kapasitas_maksimal.integer' => 'Kapasitas maksimal harus berupa bilangan bulat.',
            'kapasitas_maksimal.min' => 'Kapasitas maksimal minimal 1 ekor.',
            'kapasitas_maksimal.max' => 'Kapasitas maksimal tidak boleh melebihi 1000 ekor.',
            'kategori.required' => 'Kategori kandang wajib dipilih.',
            'kategori.in' => 'Kategori kandang harus dipilih antara Jantan, Betina, atau Isolasi/Sakit.',
        ];
    }
}
