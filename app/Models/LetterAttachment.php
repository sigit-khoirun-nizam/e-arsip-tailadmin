<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'letterable_id',
        'letterable_type',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'checksum_sha256',
        'uploaded_by',
    ];

    public function letterable()
    {
        return $this->morphTo();
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
