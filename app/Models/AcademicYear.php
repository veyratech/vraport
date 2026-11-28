<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'academic_years';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'school_id',
        'name',
        'semester',
        'is_active',
        'report_date',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'report_date' => 'date',
    ];

    public function classes()
    {
        return $this->hasMany(ClassModel::class);
    }

    public function teacherSubjectClasses()
    {
        return $this->hasMany(TeacherSubjectClass::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
