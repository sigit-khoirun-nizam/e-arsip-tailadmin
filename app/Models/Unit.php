<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'short_name',
        'color',
        'description',
        'kepala_unit_id',
    ];

    public function kepalaUnit()
    {
        return $this->belongsTo(User::class, 'kepala_unit_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function outgoingLetters()
    {
        return $this->hasMany(OutgoingLetter::class);
    }

    public function ordners()
    {
        return $this->hasMany(Ordner::class);
    }

    public function archives()
    {
        return $this->hasMany(Archive::class);
    }

    public function archivePermissions()
    {
        return $this->hasMany(ArchivePermission::class);
    }
}
