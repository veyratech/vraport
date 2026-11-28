<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P5Score extends Model
{
    use HasFactory;

    protected $table = 'p5_scores';

    protected $fillable = [
        'p5_project_target_id',
        'student_id',
        'predicate',
    ];

    public function target()
    {
        return $this->belongsTo(P5ProjectTarget::class, 'p5_project_target_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
