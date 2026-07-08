<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchiveVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'archive_id',
        'archive_file_id',
        'version',
        'notes',
        'created_by',
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function archiveFile()
    {
        return $this->belongsTo(ArchiveFile::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
