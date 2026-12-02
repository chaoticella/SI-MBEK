<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Kambing extends Model
{
    protected $table = 'kambing';
    protected $primaryKey = 'id_kambing';

    protected $fillable = [
        'kode_kambing',
        'kandang_id',
        'id_kandang',
        'ras',
        'jenis_ras',
        'jenis_kelamin',
        'tanggal_lahir',
        'status',
        'status_ternak',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'status_aktif'  => 'boolean',
    ];

    public function kandang(): BelongsTo
    {
        $fk = Schema::hasColumn($this->table, 'kandang_id') ? 'kandang_id' : 'id_kandang';

        return $this->belongsTo(Kandang::class, $fk, 'id_kandang');
    }

    public function perkawinanSebagaiPejantan(): HasMany
    {
        return $this->hasMany(Perkawinan::class, 'pejantan_id', 'id_kambing');
    }

    public function perkawinanSebagaiIndukan(): HasMany
    {
        return $this->hasMany(Perkawinan::class, 'indukan_id', 'id_kambing');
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
        if (! empty($this->attributes['kode_kambing'])) {
            return $this->attributes['kode_kambing'];
        }

        return 'KMB-' . str_pad((string) ($this->attributes['id_kambing'] ?? 0), 3, '0', STR_PAD_LEFT);
    }

    public function getRasLabelAttribute(): string
    {
        return $this->attributes['ras'] ?? $this->attributes['jenis_ras'] ?? '-';
    }

    public function getStatusTernakLabelAttribute(): string
    {
        $val = $this->attributes['status'] ?? $this->attributes['status_ternak'] ?? '-';

        return match ($val) {
            'indukan'   => 'Indukan',
            'anakan'    => 'Anakan',
            'siap_jual' => 'Siap Jual',
            default     => ucfirst((string) $val),
        };
    }

    public function getLabelAttribute(): string
    {
        return $this->kode . ' (' . $this->ras_label . ')';
    }
}
