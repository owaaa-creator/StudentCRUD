<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->code }} Students | StudentHub</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f4f6fb; color: #20283a; }
        .sidebar { width: 245px; height: 100vh; background: #172554; color: white; position: fixed; padding: 30px 20px; }
        .brand { font-size: 22px; font-weight: bold; margin-bottom: 45px; }
        .brand span { color: #60a5fa; }
        .menu-label { color: #94a3b8; font-size: 11px; letter-spacing: 2px; margin-bottom: 15px; }
        .menu a { display: block; color: #cbd5e1; text-decoration: none; padding: 14px; border-radius: 9px; margin-bottom: 8px; }
        .menu a.active, .menu a:hover { background: #2563eb; color: white; }
        .main { margin-left: 245px; padding: 35px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 25px; padding: 22px 26px; background: linear-gradient(135deg, #ffffff, #f8fbff); border: 1px solid #e6edf7; border-left: 5px solid #2563eb; border-radius: 14px; box-shadow: 0 5px 18px #1725540a; }
        .topbar h1 { color: #172554; font-size: 28px; line-height: 1.2; letter-spacing: -0.4px; margin: 0; }
        .topbar p { color: #64748b; margin-top: 8px; font-size: 14px; line-height: 1.5; }
        .back-link, .edit-link { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 0 14px; border: 1px solid #bfdbfe; border-radius: 8px; background: #eff6ff; color: #1d4ed8; text-decoration: none; font-size: 13px; font-weight: bold; transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease; }
        .back-link:hover, .edit-link:hover { background: #dbeafe; box-shadow: 0 3px 8px #1d4ed822; transform: translateY(-1px); }
        .back-link:focus-visible, .edit-link:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
        .back-link:active, .edit-link:active { transform: translateY(0); }
        .header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .content { background: white; padding: 24px; border-radius: 14px; box-shadow: 0 4px 20px #00000008; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { background: #f8fafc; color: #64748b; text-align: left; font-size: 12px; padding: 14px 12px; text-transform: uppercase; }
        td { padding: 15px 12px; border-bottom: 1px solid #edf0f5; font-size: 14px; }
        .empty { text-align: center; padding: 35px; color: #64748b; }
        .pagination { margin-top: 18px; }
        @media (max-width: 768px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 20px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .topbar { padding: 18px 20px; }
        }
    </style>
</head>
<body>
    @include('partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div>
                <h1>{{ $course->code }}</h1>
                <p>{{ $course->name }} — {{ $students->total() }} student{{ $students->total() === 1 ? '' : 's' }}</p>
            </div>
            <div class="header-actions">
                <a class="edit-link" href="{{ route('courses.edit', $course) }}">Edit Course</a>
                <a class="back-link" href="{{ route('students.index', ['course' => $course->code]) }}">Records</a>
                <a class="back-link" href="{{ route('courses.index') }}">Courses</a>
            </div>
        </header>

        <section class="content">
            <table>
                <thead>
                    <tr>
                        <th>Student Number</th>
                        <th>Student Name</th>
                        <th>Email Address</th>
                        <th>Year Level</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->student_number }}</td>
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->year_level }}</td>
                            <td>
                                <a class="edit-link" href="{{ route('students.edit', $student->id) }}">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">No students are registered in this course yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">{{ $students->links() }}</div>
        </section>
    </main>
</body>
</html>
