<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'schools';

    protected $fillable = [
        'name',
        'code',
        'npsn',
        'level',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'letterhead',
        'principal_name',
        'principal_nip',
        'principal_signature',
        'graduation_date',
        'skl_letter_number_format',
        'status',
        'subscription_expires_at',
    ];

    protected $casts = [
        'subscription_expires_at' => 'date',
        'graduation_date'         => 'date',
    ];

    public function getIsExpiredAttribute(): bool
    {
        if ($this->status === 'inactive') {
            return true;
        }
        if ($this->subscription_expires_at && $this->subscription_expires_at->isPast() && !$this->subscription_expires_at->isToday()) {
            return true;
        }
        return false;
    }

    public function getDaysLeftAttribute(): ?int
    {
        if (!$this->subscription_expires_at) {
            return null; // Unlimited / No expiry set
        }
        return (int) now()->startOfDay()->diffInDays($this->subscription_expires_at, false);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!empty($this->logo) && file_exists(public_path('storage/' . $this->logo))) {
            return asset('storage/' . $this->logo);
        }
        return null;
    }

    public function getPrincipalSignatureUrlAttribute(): ?string
    {
        if (!empty($this->principal_signature) && file_exists(public_path('storage/' . $this->principal_signature))) {
            return asset('storage/' . $this->principal_signature);
        }
        return null;
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function schoolAdmins()
    {
        return $this->hasMany(User::class)->where('role', 'school_admin');
    }

    public function teachers()
    {
        return $this->hasMany(User::class)->where('role', 'teacher');
    }

    public function academicYears()
    {
        return $this->hasMany(AcademicYear::class);
    }

    public function classes()
    {
        return $this->hasMany(ClassModel::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }
}
