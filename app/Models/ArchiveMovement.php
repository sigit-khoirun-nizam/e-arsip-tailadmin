<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchiveMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'archive_id',
        'from_ordner_id',
        'to_ordner_id',
        'moved_by',
        'note',
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function fromOrdner()
    {
        return $this->belongsTo(Ordner::class, 'from_ordner_id');
    }

    public function toOrdner()
    {
        return $this->belongsTo(Ordner::class, 'to_ordner_id');
    }

    public function mover()
    {
        return $this->belongsTo(User::class, 'moved_by');
    }
}
