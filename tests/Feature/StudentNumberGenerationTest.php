<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentNumberGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_numbers_are_generated_sequentially_for_the_current_year(): void
    {
        $year = now()->format('Y');

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee($year.'-0001');

        $this->post(route('students.store'), $this->studentData('first@example.com') + [
            'student_number' => 'CUSTOM-NUMBER',
        ])->assertRedirect(route('students.index'));

        $this->assertSame($year.'-0001', Student::query()->firstOrFail()->student_number);

        $this->get(route('students.create'))
            ->assertSee($year.'-0002');

        $this->post(route('students.store'), $this->studentData('second@example.com'))
            ->assertRedirect(route('students.index'));

        $this->assertSame(
            [$year.'-0001', $year.'-0002'],
            Student::query()->orderBy('id')->pluck('student_number')->all()
        );
    }

    public function test_courses_are_limited_to_the_supported_programs(): void
    {
        $response = $this->get(route('students.create'));

        foreach ([
            'BSIT - Bachelor of Science in Information Technology',
            'BSHM - Bachelor of Science in Hospitality Management',
            'BSOA - Bachelor of Science in Office Administration',
            'BSBA - Bachelor of Science in Business Administration',
            'CRIM - Bachelor of Science in Criminology',
            'BSED - Bachelor of Secondary Education',
        ] as $courseLabel) {
            $response->assertSee($courseLabel);
        }

        $this->post(route('students.store'), array_replace(
            $this->studentData('invalid-course@example.com'),
            ['course' => 'BS Information Technology']
        ))->assertSessionHasErrors('course');

        $this->assertDatabaseCount('students', 0);
    }

    private function studentData(string $email): array
    {
        return [
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => $email,
            'gender' => 'Female',
            'course' => 'BSIT',
            'year_level' => '1st Year',
        ];
    }
}
