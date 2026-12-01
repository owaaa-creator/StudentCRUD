<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display all students
    public function index(Request $request)
    {
        $courses = Course::query()->orderBy('code')->pluck('name', 'code')->all();
        $query = Student::query()->latest();

        $search = $request->query('search');
        if (is_string($search) && trim($search) !== '') {
            foreach (preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY) as $term) {
                $query->where(function ($studentQuery) use ($term) {
                    $studentQuery->where('student_number', 'like', '%'.$term.'%')
                        ->orWhere('first_name', 'like', '%'.$term.'%')
                        ->orWhere('last_name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            }
        }

        $selectedCourse = $request->query('course');
        if (is_string($selectedCourse) && array_key_exists($selectedCourse, $courses)) {
            $query->where('course', $selectedCourse);
        } else {
            $selectedCourse = '';
        }

        $students = $query->paginate(10)->withQueryString();

        return view('students.index', [
            'courses' => $courses,
            'search' => is_string($search) ? $search : '',
            'selectedCourse' => $selectedCourse,
            'students' => $students,
        ]);
    }

    // Show add student form
    public function create()
    {
        return view('students.create', [
            'courses' => Course::query()->where('is_closed', false)->orderBy('code')->pluck('name', 'code')->all(),
            'nextStudentNumber' => $this->nextStudentNumber(),
        ]);
    }

    // Save new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'gender' => 'required|string',
            'course' => [
                'required',
                'string',
                Rule::exists('courses', 'code')->where('is_closed', false),
            ],
            'year_level' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $validated['student_number'] = $this->nextStudentNumber();

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    // Show edit student form
    public function edit(Student $student)
    {
        $courses = Course::query()
            ->where(function ($query) use ($student) {
                $query->where('is_closed', false)
                    ->orWhere('code', $student->course);
            })
            ->orderBy('code')
            ->pluck('name', 'code')
            ->all();

        return view('students.edit', [
            'courses' => $courses,
            'student' => $student,
        ]);
    }

    // Update student information
    public function update(Request $request, Student $student)
    {
        $availableCourseCodes = Course::query()
            ->where(function ($query) use ($student) {
                $query->where('is_closed', false)
                    ->orWhere('code', $student->course);
            })
            ->pluck('code')
            ->all();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'gender' => 'required|string',
            'course' => ['required', 'string', Rule::in($availableCourseCodes)],
            'year_level' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function nextStudentNumber(): string
    {
        $year = now()->format('Y');
        $lastNumber = Student::query()
            ->where('student_number', 'like', $year.'-%')
            ->pluck('student_number')
            ->map(function (string $studentNumber) use ($year): int {
                if (preg_match('/^'.$year.'-(\d+)$/', $studentNumber, $matches) !== 1) {
                    return 0;
                }

                return (int) $matches[1];
            })
            ->max() ?? 0;

        return sprintf('%s-%04d', $year, $lastNumber + 1);
    }
}
