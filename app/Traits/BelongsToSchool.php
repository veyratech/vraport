<?php

namespace App\Traits;

use App\Models\School;
use App\Scopes\SchoolScope;
use Illuminate\Support\Facades\Auth;

trait BelongsToSchool
{
    public static function bootBelongsToSchool(): void
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function ($model) {
            // Automatically set school_id from authenticated user if not provided
            if (empty($model->school_id) && Auth::hasUser()) {
                $user = Auth::user();
                if (!empty($user->school_id)) {
                    $model->school_id = $user->school_id;
                } elseif ($user->role === 'super_admin' && !empty(session('superadmin_active_school_id'))) {
                    $model->school_id = session('superadmin_active_school_id');
                }
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
