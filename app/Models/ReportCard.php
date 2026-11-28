<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportCard extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'report_cards';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($reportCard) {
            if (empty($reportCard->qr_hash_token)) {
                $reportCard->qr_hash_token = sha1(\Illuminate\Support\Str::uuid() . now()->timestamp . \Illuminate\Support\Str::random(16));
            }
        });
    }

    protected $fillable = [
        'school_id',
        'student_id',
        'academic_year_id',
        'class_id',
        'final_attendance_sick',
        'final_attendance_permission',
        'final_attendance_alpha',
        'notes_homeroom',
        'promotion_status',
        'promotion_target_class',
        'promotion_notes',
        'extracurriculars',
        'achievements',
        'qr_hash_token',
        'is_locked',
    ];

    protected $casts = [
        'is_locked'                   => 'boolean',
        'final_attendance_sick'       => 'integer',
        'final_attendance_permission' => 'integer',
        'final_attendance_alpha'      => 'integer',
        'extracurriculars'            => 'array',
        'achievements'                => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }
}
