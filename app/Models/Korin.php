<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Korin extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'isi',
        'unit_pengirim_id',
        'dibuat_oleh',
        'status',
        'file_path',
        'is_esign',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'is_esign' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function unitPengirim()
    {
        return $this->belongsTo(Unit::class, 'unit_pengirim_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function korinTujuans()
    {
        return $this->hasMany(KorinTujuan::class);
    }

    public function korinDisposisis()
    {
        return $this->hasMany(KorinDisposisi::class);
    }

    public function korinHistories()
    {
        return $this->hasMany(KorinHistory::class);
    }
}
