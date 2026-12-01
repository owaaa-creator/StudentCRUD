<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_page_shows_student_counts(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');
        $this->createStudent('2026-0002', 'BSIT', 'Jamie');
        $this->createStudent('2026-0003', 'BSHM', 'Taylor');

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('2 students')
            ->assertSee('1 student');
    }

    public function test_course_page_only_shows_students_in_that_course(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');
        $this->createStudent('2026-0002', 'BSHM', 'Taylor');

        $this->get(route('courses.show', 'BSIT'))
            ->assertOk()
            ->assertSee('Alex')
            ->assertDontSee('Taylor');
    }

    public function test_unknown_course_returns_not_found(): void
    {
        $this->get(route('courses.show', 'UNKNOWN'))
            ->assertNotFound();
    }

    public function test_course_code_can_be_changed_and_existing_students_follow_it(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');

        $this->put(route('courses.update', 'BSIT'), [
            'code' => 'bsitx',
            'name' => 'Bachelor of Science in Information Technology Updated',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'code' => 'BSITX',
            'name' => 'Bachelor of Science in Information Technology Updated',
        ]);
        $this->assertDatabaseHas('students', [
            'student_number' => '2026-0001',
            'course' => 'BSITX',
        ]);
    }

    public function test_course_deletion_is_blocked_while_students_are_enrolled(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');

        $this->delete(route('courses.destroy', 'BSIT'))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('courses', ['code' => 'BSIT']);
        $this->assertDatabaseHas('students', ['student_number' => '2026-0001']);
    }

    public function test_empty_course_can_be_deleted(): void
    {
        $this->delete(route('courses.destroy', 'BSED'))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', ['code' => 'BSED']);
    }

    public function test_empty_course_links_to_add_student_with_course_preselected(): void
    {
        $this->get(route('courses.index'))
            ->assertSee(route('students.create', ['course' => 'BSBA']));

        $this->get(route('students.create', ['course' => 'BSBA']))
            ->assertSee('value="BSBA" selected', false);
    }

    public function test_course_can_be_closed_and_reopened(): void
    {
        $this->patch(route('courses.toggle-status', 'BSBA'))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course closed successfully.');

        $this->assertDatabaseHas('courses', ['code' => 'BSBA', 'is_closed' => true]);
        $this->get(route('courses.index'))
            ->assertSee('Closed Course')
            ->assertSee('Reopen Course')
            ->assertDontSee(route('students.create', ['course' => 'BSBA']));
        $this->get(route('students.create'))->assertDontSee('value="BSBA"', false);

        $this->patch(route('courses.toggle-status', 'BSBA'))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course reopened successfully.');

        $this->assertDatabaseHas('courses', ['code' => 'BSBA', 'is_closed' => false]);
        $this->get(route('courses.index'))
            ->assertSee(route('students.create', ['course' => 'BSBA']));
        $this->get(route('students.create', ['course' => 'BSBA']))
            ->assertSee('value="BSBA" selected', false);
    }

    public function test_closed_course_rejects_new_student_registration(): void
    {
        $this->patch(route('courses.toggle-status', 'BSBA'));

        $this->post(route('students.store'), [
            'first_name' => 'Alex',
            'last_name' => 'Student',
            'email' => 'alex@example.com',
            'gender' => 'Female',
            'course' => 'BSBA',
            'year_level' => '1st Year',
        ])->assertSessionHasErrors('course');

        $this->assertDatabaseMissing('students', ['email' => 'alex@example.com']);
    }

    public function test_existing_student_can_keep_a_closed_course_while_editing(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');
        $student = Student::query()->where('student_number', '2026-0001')->firstOrFail();
        $this->patch(route('courses.toggle-status', 'BSIT'));

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('value="BSIT" selected', false);

        $this->put(route('students.update', $student), [
            'first_name' => 'Alexandra',
            'last_name' => 'Student',
            'email' => 'alex@example.com',
            'gender' => 'Female',
            'course' => 'BSIT',
            'year_level' => '1st Year',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'student_number' => '2026-0001',
            'first_name' => 'Alexandra',
            'course' => 'BSIT',
        ]);
    }

    public function test_records_can_be_searched_and_filtered_by_course(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Jamie');
        $this->createStudent('2026-0002', 'BSHM', 'Taylor');

        $this->get(route('students.index', [
            'search' => 'Jamie',
            'course' => 'BSIT',
        ]))
            ->assertOk()
            ->assertSee('Jamie')
            ->assertDontSee('Taylor');
    }

    public function test_dashboard_shows_totals_and_course_enrollment(): void
    {
        $this->createStudent('2026-0001', 'BSIT', 'Alex');
        $this->createStudent('2026-0002', 'BSIT', 'Jamie');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Students')
            ->assertSee('2')
            ->assertSee('Total Courses')
            ->assertSee('Enrollment by Course')
            ->assertSee('BSIT — Bachelor of Science in Information Technology');
    }

    public function test_records_page_has_requested_navigation_order_without_extra_add_button(): void
    {
        $this->get(route('students.index'))
            ->assertSeeInOrder(['Dashboard', 'Records', 'Courses', 'Add Student'])
            ->assertDontSee('class="add-btn"');
    }

    public function test_courses_can_be_added(): void
    {
        $this->post(route('courses.store'), [
            'code' => 'bscs',
            'name' => 'Bachelor of Science in Computer Science',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'code' => 'BSCS',
            'name' => 'Bachelor of Science in Computer Science',
        ]);
    }

    private function createStudent(string $studentNumber, string $course, string $firstName): void
    {
        Student::create([
            'student_number' => $studentNumber,
            'first_name' => $firstName,
            'last_name' => 'Student',
            'email' => strtolower($firstName).'@example.com',
            'gender' => 'Female',
            'course' => $course,
            'year_level' => '1st Year',
        ]);
    }
}
