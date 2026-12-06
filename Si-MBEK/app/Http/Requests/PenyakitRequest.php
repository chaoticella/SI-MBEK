<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenyakitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kambing'    => ['required', 'integer', Rule::exists('kambing', 'id_kambing')],
            'tanggal_sakit' => ['required', 'date', 'before_or_equal:today'],
            'gejala'        => ['required', 'string', 'min:3', 'max:2000'],
            'jenis_obat_vaksin' => ['nullable', 'string', 'max:255'],

            // status akhir dipilih lewat radio (dinamis jQuery)
            'status_akhir'     => ['required', Rule::in(['sakit', 'sembuh', 'mati'])],
            'tanggal_sembuh'   => ['nullable', 'required_if:status_akhir,sembuh', 'date',
                                   'after_or_equal:tanggal_sakit', 'before_or_equal:today'],
            'tanggal_kematian' => ['nullable', 'required_if:status_akhir,mati', 'date',
                                   'after_or_equal:tanggal_sakit', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_kambing'        => 'kambing',
            'tanggal_sakit'     => 'tanggal sakit',
            'tanggal_sembuh'    => 'tanggal sembuh',
            'tanggal_kematian'  => 'tanggal kematian',
            'status_akhir'      => 'status',
            'jenis_obat_vaksin' => 'obat/vaksin',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_sembuh.required_if'   => 'Tanggal sembuh wajib diisi jika status Sembuh.',
            'tanggal_kematian.required_if' => 'Tanggal kematian wajib diisi jika status Mati.',
        ];
    }

    /** Data siap simpan ke tabel penyakit (kolom mengikuti ERD). */
    public function dataPenyakit(): array
    {
        $v = $this->validated();
        $status = $v['status_akhir'];

        return [
            'id_kambing'        => $v['id_kambing'],
            'tanggal_sakit'     => $v['tanggal_sakit'],
            'gejala'            => $v['gejala'],
            'jenis_obat_vaksin' => $v['jenis_obat_vaksin'] ?? null,
            'tanggal_sembuh'    => $status === 'sembuh' ? $v['tanggal_sembuh'] : null,
            'tanggal_kematian'  => $status === 'mati' ? $v['tanggal_kematian'] : null,
        ];
    }
}
