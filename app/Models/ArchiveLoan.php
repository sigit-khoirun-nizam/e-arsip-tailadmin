<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchiveLoan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'archive_id',
        'borrower_id',
        'loan_date',
        'return_date',
        'status',
        'approved_by',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'return_date' => 'date',
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
