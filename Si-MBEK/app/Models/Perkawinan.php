<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perkawinan extends Model
{
    protected $table = 'perkawinan';
    protected $primaryKey = 'id_perkawinan';

    protected $fillable = [
        'id_pejantan',
        'id_betina',
        'id_user',
        'tanggal_kawin',
        'tanggal_melahirkan',
        'litter_size',
    ];

    protected $casts = [
        'tanggal_kawin'      => 'date',
        'tanggal_melahirkan' => 'date',
        'litter_size'        => 'integer',
    ];

    public function pejantan(): BelongsTo
    {
        return $this->belongsTo(Kambing::class, 'id_pejantan', 'id_kambing');
    }

    public function betina(): BelongsTo
    {
        return $this->belongsTo(Kambing::class, 'id_betina', 'id_kambing');
    }

    /**
     * Alias kompatibilitas.
     */
    public function indukan(): BelongsTo
    {
        return $this->betina();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function sudahMelahirkan(): bool
    {
        return $this->tanggal_melahirkan !== null;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->sudahMelahirkan() ? 'Sudah Melahirkan' : 'Menunggu Lahir';
    }
}
