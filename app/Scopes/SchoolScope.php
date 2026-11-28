<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class SchoolScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::hasUser()) {
            $user = Auth::user();

            // Super Admin can see all schools/records or filter by selected context
            if ($user->role === 'super_admin') {
                $activeSchoolId = session('superadmin_active_school_id');
                if (!empty($activeSchoolId)) {
                    $builder->where($model->getTable() . '.school_id', $activeSchoolId);
                }
                return;
            }

            // If user belongs to a specific school, filter only data from that school
            if (!empty($user->school_id)) {
                $builder->where($model->getTable() . '.school_id', $user->school_id);
            } else {
                // User has no school assigned → fail closed (see audit 1.2).
                $builder->whereRaw('1 = 0');
            }
        }
    }
}
