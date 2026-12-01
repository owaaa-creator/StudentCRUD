<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->withCount('students')
            ->orderBy('code')
            ->get();

        return view('dashboard', [
            'totalCourses' => $courses->count(),
            'totalStudents' => Student::query()->count(),
            'courses' => $courses,
            'maxEnrollment' => max(1, (int) $courses->max('students_count')),
        ]);
    }
}
