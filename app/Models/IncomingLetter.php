<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class IncomingLetter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'no_surat',
        'tanggal',
        'pengirim_id',
        'referensi',
        'tentang',
        'status',
        'disposisi',
    ];

    protected $casts = [
        'tanggal' => 'date',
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

    public function pengirim()
    {
        return $this->belongsTo(Pengirim::class);
    }

    public function letterAttachments()
    {
        return $this->morphMany(LetterAttachment::class, 'letterable');
    }
}
