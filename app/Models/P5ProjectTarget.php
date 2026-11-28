<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P5ProjectTarget extends Model
{
    use HasFactory;

    protected $table = 'p5_project_targets';

    protected $fillable = [
        'p5_project_id',
        'dimension',
        'element',
        'sub_element',
    ];

    public function project()
    {
        return $this->belongsTo(P5Project::class, 'p5_project_id');
    }

    public function scores()
    {
        return $this->hasMany(P5Score::class, 'p5_project_target_id');
    }
}
