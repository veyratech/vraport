<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'assessments';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'teacher_subject_class_id',
        'title',
        'type',
        'weight',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
    ];

    public function teacherSubjectClass()
    {
        return $this->belongsTo(TeacherSubjectClass::class);
    }

    public function studentScores()
    {
        return $this->hasMany(StudentScore::class);
    }
}
