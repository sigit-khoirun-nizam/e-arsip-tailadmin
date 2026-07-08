<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchiveBox extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'unit_id',
        'archive_rack_id',
        'status',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function archiveRack()
    {
        return $this->belongsTo(ArchiveRack::class);
    }

    public function ordners()
    {
        return $this->hasMany(Ordner::class);
    }
}
