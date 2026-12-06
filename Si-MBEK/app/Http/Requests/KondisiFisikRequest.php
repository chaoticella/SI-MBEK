<?php

namespace App\Http\Requests;

use App\Models\KondisiFisik;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KondisiFisikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idKondisi = $this->route('kondisi')?->id_kondisi;

        return [
            'id_kambing'   => ['required', 'integer', Rule::exists('kambing', 'id_kambing')],
            'tanggal_cek'  => [
                'required', 'date', 'before_or_equal:today',
                function ($attr, $value, $fail) use ($idKondisi) {
                    $sudahAda = KondisiFisik::where('id_kambing', $this->input('id_kambing'))
                        ->whereDate('tanggal_cek', $value)
                        ->when($idKondisi, fn ($q) => $q->whereKeyNot($idKondisi))
                        ->exists();
                    if ($sudahAda) {
                        $fail('Kambing ini sudah dicek pada tanggal tersebut. Silakan edit data yang sudah ada.');
                    }
                },
            ],
            'berat_badan'  => ['required', 'numeric', 'min:0.5', 'max:200'],
            'nafsu_makan'  => ['required', Rule::in(['baik', 'sedang', 'buruk'])],
            'suhu_tubuh'   => ['required', 'numeric', 'between:35,43'],
            'bcs'          => ['nullable', 'numeric', 'between:1,5'],
            'famacha'      => ['nullable', 'integer', 'between:1,5'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_kambing'   => 'kambing',
            'tanggal_cek'  => 'tanggal cek',
            'berat_badan'  => 'berat badan',
            'nafsu_makan'  => 'nafsu makan',
            'suhu_tubuh'   => 'suhu tubuh',
            'bcs'          => 'BCS',
            'famacha'      => 'FAMACHA',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_cek.before_or_equal' => 'Tanggal cek tidak boleh melebihi hari ini.',
        ];
    }

    /** Ganti koma jadi titik (pegawai di HP sering ketik "38,9"). */
    protected function prepareForValidation(): void
    {
        $angka = ['berat_badan', 'suhu_tubuh', 'bcs'];
        $data = [];
        foreach ($angka as $f) {
            if ($this->filled($f)) {
                $data[$f] = str_replace(',', '.', $this->input($f));
            }
        }
        $this->merge($data);
    }
}
