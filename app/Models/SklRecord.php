<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SklRecord extends Model
{
    use HasFactory, BelongsToSchool;

    protected $table = 'skl_records';

    protected $fillable = [
        'school_id',
        'student_id',
        'academic_year_id',
        'letter_number',
        'status',
        'average_score',
        'exam_score',
        'notes',
        'qr_hash_token',
    ];

    protected $casts = [
        'average_score' => 'float',
        'exam_score'    => 'float',
    ];

    protected static function booted()
    {
        static::creating(function ($skl) {
            if (empty($skl->qr_hash_token)) {
                $skl->qr_hash_token = sha1(Str::uuid() . now()->timestamp . Str::random(16));
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
