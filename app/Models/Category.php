<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'retention_years',
        'unit_id',
        'created_by',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function ordners()
    {
        return $this->hasMany(Ordner::class);
    }

    public function archives()
    {
        return $this->hasMany(Archive::class);
    }

    public function retentionRule()
    {
        return $this->hasOne(RetentionRule::class);
    }
}
