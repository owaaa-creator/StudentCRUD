<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->withCount('students')
            ->orderBy('code')
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $this->normalizeCourseCode($request);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_num', Rule::unique('courses', 'code')],
            'name' => ['required', 'string', 'max:191', Rule::unique('courses', 'name')],
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course added successfully.');
    }

    public function show(Course $course)
    {
        $students = $course->students()->latest()->paginate(10);

        return view('courses.show', compact('course', 'students'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->normalizeCourseCode($request);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                'alpha_num',
                Rule::unique('courses', 'code')->ignore($course->id),
            ],
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('courses', 'name')->ignore($course->id),
            ],
        ]);

        DB::transaction(function () use ($course, $validated) {
            $oldCode = $course->code;
            $course->update($validated);

            if ($oldCode !== $course->code) {
                Student::query()
                    ->where('course', $oldCode)
                    ->update(['course' => $course->code]);
            }
        });

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function toggleStatus(Course $course)
    {
        $course->update(['is_closed' => ! $course->is_closed]);

        return redirect()->route('courses.index')
            ->with('success', $course->is_closed ? 'Course closed successfully.' : 'Course reopened successfully.');
    }

    public function destroy(Course $course)
    {
        if ($course->students()->exists()) {
            return redirect()->route('courses.index')
                ->with('error', 'This course still has students and cannot be deleted.');
        }

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function normalizeCourseCode(Request $request): void
    {
        $code = $request->input('code');

        if (is_string($code)) {
            $request->merge(['code' => strtoupper(trim($code))]);
        }
    }
}
