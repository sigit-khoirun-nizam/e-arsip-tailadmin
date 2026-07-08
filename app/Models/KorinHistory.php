<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KorinHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'korin_id',
        'user_id',
        'action',
        'notes',
    ];

    public function korin()
    {
        return $this->belongsTo(Korin::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
