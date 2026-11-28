<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassModel extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'classes';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'school_id',
        'name',
        'grade_level',
        'academic_year_id',
        'homeroom_teacher_id',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function homeroomTeacher()
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function teacherSubjectClasses()
    {
        return $this->hasMany(TeacherSubjectClass::class, 'class_id');
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class, 'class_id');
    }
}
