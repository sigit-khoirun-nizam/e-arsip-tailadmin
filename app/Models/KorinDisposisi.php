<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KorinDisposisi extends Model
{
    use HasFactory;

    protected $fillable = [
        'korin_id',
        'dari_user_id',
        'ke_user_id',
        'catatan',
        'status',
        'tanggal_disposisi',
    ];

    protected $casts = [
        'tanggal_disposisi' => 'datetime',
    ];

    public function korin()
    {
        return $this->belongsTo(Korin::class);
    }

    public function dariUser()
    {
        return $this->belongsTo(User::class, 'dari_user_id');
    }

    public function keUser()
    {
        return $this->belongsTo(User::class, 'ke_user_id');
    }
}
