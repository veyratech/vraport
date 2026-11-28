<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory, BelongsToSchool;

    protected $table = 'announcements';

    protected $fillable = [
        'school_id',
        'author_id',
        'title',
        'content',
        'category',
        'target_role',
        'event_date',
        'is_pinned',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_pinned'  => 'boolean',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
