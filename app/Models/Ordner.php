<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordner extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'category_id',
        'code',
        'period',
        'archive_box_id',
        'status',
        'retention_expires_at',
    ];

    protected $casts = [
        'retention_expires_at' => 'datetime',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function archiveBox()
    {
        return $this->belongsTo(ArchiveBox::class);
    }

    public function archives()
    {
        return $this->hasMany(Archive::class);
    }

    public function archiveMovementsFrom()
    {
        return $this->hasMany(ArchiveMovement::class, 'from_ordner_id');
    }

    public function archiveMovementsTo()
    {
        return $this->hasMany(ArchiveMovement::class, 'to_ordner_id');
    }
}
