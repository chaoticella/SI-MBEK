<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kambing extends Model
{
    protected $table = 'kambing';
    protected $primaryKey = 'id_kambing';

    protected $fillable = [
        'id_kandang',
        'jenis_ras',
        'jenis_kelamin',
        'tanggal_lahir',
        'status_ternak',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'status_aktif'  => 'boolean',
    ];

    public function kandang(): BelongsTo
    {
        return $this->belongsTo(Kandang::class, 'id_kandang', 'id_kandang');
    }

    public function perkawinanSebagaiPejantan(): HasMany
    {
        return $this->hasMany(Perkawinan::class, 'id_pejantan', 'id_kambing');
    }

    public function perkawinanSebagaiBetina(): HasMany
    {
        return $this->hasMany(Perkawinan::class, 'id_betina', 'id_kambing');
    }

    /**
     * Alias kompatibilitas.
     */
    public function perkawinanSebagaiIndukan(): HasMany
    {
        return $this->perkawinanSebagaiBetina();
    }

    public function kondisiFisik(): HasMany
    {
        return $this->hasMany(KondisiFisik::class, 'id_kambing', 'id_kambing');
    }

    public function penyakit(): HasMany
    {
        return $this->hasMany(Penyakit::class, 'id_kambing', 'id_kambing');
    }

    public function penyakitAktif(): HasMany
    {
        return $this->penyakit()
            ->whereNull('tanggal_sembuh')
            ->whereNull('tanggal_kematian');
    }

    public function getKodeAttribute(): string
    {
        return 'KMB-' . str_pad((string) ($this->attributes['id_kambing'] ?? 0), 3, '0', STR_PAD_LEFT);
    }

    public function getRasLabelAttribute(): string
    {
        return $this->attributes['jenis_ras'] ?? '-';
    }

    public function getStatusTernakLabelAttribute(): string
    {
        return match ($this->attributes['status_ternak'] ?? null) {
            'indukan' => 'Indukan',
            'anakan'  => 'Anakan',
            default   => ucfirst((string) ($this->attributes['status_ternak'] ?? '-')),
        };
    }

    public function getLabelAttribute(): string
    {
        return $this->kode . ' (' . $this->ras_label . ')';
    }
}
