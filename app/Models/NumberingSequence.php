<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NumberingSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'prefix',
        'year',
        'month',
        'last_number',
    ];
}
