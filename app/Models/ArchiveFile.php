<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchiveFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'archive_id',
        'original_name',
        'file_path',
        'extension',
        'mime_type',
        'file_size',
        'checksum_sha256',
        'uploaded_by',
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function archiveVersions()
    {
        return $this->hasMany(ArchiveVersion::class);
    }
}
