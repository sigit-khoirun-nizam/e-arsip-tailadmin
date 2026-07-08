<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Archive extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'code',
        'title',
        'description',
        'category_id',
        'document_type_id',
        'unit_id',
        'uploaded_by',
        'pic_id',
        'status',
        'shelf_code',
        'qr_code',
        'ordner_id',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function ordner()
    {
        return $this->belongsTo(Ordner::class);
    }

    public function archiveFiles()
    {
        return $this->hasMany(ArchiveFile::class);
    }

    public function archiveVersions()
    {
        return $this->hasMany(ArchiveVersion::class);
    }

    public function archiveApprovals()
    {
        return $this->hasMany(ArchiveApproval::class);
    }

    public function archivePermissions()
    {
        return $this->hasMany(ArchivePermission::class);
    }

    public function archiveLoans()
    {
        return $this->hasMany(ArchiveLoan::class);
    }

    public function archiveMovements()
    {
        return $this->hasMany(ArchiveMovement::class);
    }
}
