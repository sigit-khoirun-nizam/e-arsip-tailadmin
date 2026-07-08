<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class OutgoingLetter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tanggal',
        'tanggal_pengiriman',
        'tanggal_penerimaan',
        'nomor_surat',
        'unit_id',
        'document_type_id',
        'kepada',
        'perihal',
        'referensi',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_pengiriman' => 'date',
        'tanggal_penerimaan' => 'date',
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

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function letterAttachments()
    {
        return $this->morphMany(LetterAttachment::class, 'letterable');
    }
}
