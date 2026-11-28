<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('app:status', function () {
    $schools = \App\Models\School::count();
    $users = \App\Models\User::count();
    $students = \App\Models\Student::count();
    $classes = \App\Models\ClassModel::count();
    $lockedReport = \App\Models\ReportCard::where('is_locked', true)->first();

    $this->info("Schools count: {$schools}");
    $this->info("Users count: {$users}");
    $this->info("Students count: {$students}");
    $this->info("Classes count: {$classes}");
    if ($lockedReport) {
        $this->info("Sample locked report card ID: {$lockedReport->id} (Student ID: {$lockedReport->student_id})");
    } else {
        $first = \App\Models\ReportCard::first();
        if ($first) {
            $first->update(['is_locked' => true]);
            $this->info("Locked report card ID: {$first->id}");
        }
    }
});
