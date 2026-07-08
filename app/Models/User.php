<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'nik',
        'name',
        'email',
        'password',
        'unit_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Boot the model to auto-generate UUID.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Relations
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function createdCategories()
    {
        return $this->hasMany(Category::class, 'created_by');
    }

    public function createdDocumentTypes()
    {
        return $this->hasMany(DocumentType::class, 'created_by');
    }

    public function createdPengirims()
    {
        return $this->hasMany(Pengirim::class, 'created_by');
    }

    public function uploadedIncomingLetters()
    {
        return $this->hasMany(IncomingLetter::class, 'uploaded_by');
    }

    public function uploadedAttachments()
    {
        return $this->hasMany(LetterAttachment::class, 'uploaded_by');
    }

    public function createdKorins()
    {
        return $this->hasMany(Korin::class, 'dibuat_oleh');
    }

    public function sentDisposisi()
    {
        return $this->hasMany(KorinDisposisi::class, 'dari_user_id');
    }

    public function receivedDisposisi()
    {
        return $this->hasMany(KorinDisposisi::class, 'ke_user_id');
    }

    public function korinHistories()
    {
        return $this->hasMany(KorinHistory::class);
    }

    public function uploadedArchives()
    {
        return $this->hasMany(Archive::class, 'uploaded_by');
    }

    public function picArchives()
    {
        return $this->hasMany(Archive::class, 'pic_id');
    }

    public function uploadedArchiveFiles()
    {
        return $this->hasMany(ArchiveFile::class, 'uploaded_by');
    }

    public function createdVersions()
    {
        return $this->hasMany(ArchiveVersion::class, 'created_by');
    }

    public function archiveApprovals()
    {
        return $this->hasMany(ArchiveApproval::class, 'approver_id');
    }

    public function archivePermissions()
    {
        return $this->hasMany(ArchivePermission::class);
    }

    public function archiveLoans()
    {
        return $this->hasMany(ArchiveLoan::class, 'borrower_id');
    }

    public function approvedLoans()
    {
        return $this->hasMany(ArchiveLoan::class, 'approved_by');
    }

    public function movedArchives()
    {
        return $this->hasMany(ArchiveMovement::class, 'moved_by');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function loginHistories()
    {
        return $this->hasMany(LoginHistory::class);
    }

    public function importHistories()
    {
        return $this->hasMany(ImportHistory::class, 'uploaded_by');
    }
}
