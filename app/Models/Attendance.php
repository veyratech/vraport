<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendances';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'sick',
        'permission',
        'alpha',
    ];

    protected $casts = [
        'sick'       => 'integer',
        'permission' => 'integer',
        'alpha'      => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}