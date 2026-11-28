<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'students';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'school_id',
        'user_id',
        'nis',
        'nisn',
        'gender',
        'birth_date',
        'class_id',
        'is_cleared',
        'clearance_notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_cleared' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }

    public function studentScores()
    {
        return $this->hasMany(StudentScore::class);
    }

    public function reportCard()
    {
        return $this->hasOne(ReportCard::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
