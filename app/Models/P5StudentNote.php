<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P5StudentNote extends Model
{
    use HasFactory;

    protected $table = 'p5_student_notes';

    protected $fillable = [
        'p5_project_id',
        'student_id',
        'process_notes',
    ];

    public function project()
    {
        return $this->belongsTo(P5Project::class, 'p5_project_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
