<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class P5Project extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'p5_projects';

    protected $fillable = [
        'school_id',
        'academic_year_id',
        'class_id',
        'theme',
        'title',
        'description',
        'facilitator_id',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function facilitator()
    {
        return $this->belongsTo(User::class, 'facilitator_id');
    }

    public function targets()
    {
        return $this->hasMany(P5ProjectTarget::class, 'p5_project_id');
    }

    public function notes()
    {
        return $this->hasMany(P5StudentNote::class, 'p5_project_id');
    }
}
