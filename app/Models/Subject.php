<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'subjects';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'school_id',
        'code',
        'name',
        'category',
    ];

    public function teacherSubjectClasses()
    {
        return $this->hasMany(TeacherSubjectClass::class);
    }
}
