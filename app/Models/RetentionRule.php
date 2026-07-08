<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetentionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'active_years',
        'inactive_years',
        'final_action',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
