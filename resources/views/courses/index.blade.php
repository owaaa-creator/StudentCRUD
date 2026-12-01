<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses | StudentHub</title>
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
        .topbar { margin-bottom: 28px; padding: 22px 26px; background: linear-gradient(135deg, #ffffff, #f8fbff); border: 1px solid #e6edf7; border-left: 5px solid #2563eb; border-radius: 14px; box-shadow: 0 5px 18px #1725540a; }
        .topbar h1 { color: #172554; font-size: 28px; line-height: 1.2; letter-spacing: -0.4px; margin: 0; }
        .topbar p { color: #64748b; margin-top: 8px; font-size: 14px; line-height: 1.5; }
        .top-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .course-actions { display: flex; flex-direction: column; width: 100%; gap: 9px; margin-top: auto; padding-top: 16px; }
        .alert { margin-bottom: 18px; padding: 13px 16px; border-radius: 9px; font-size: 14px; }
        .alert.success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; }
        .alert.error { background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; }
        .course-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
        .course-card { display: flex; flex-direction: column; align-items: flex-start; min-height: 220px; background: white; padding: 22px; border: 1px solid #e6edf7; border-radius: 14px; box-shadow: 0 4px 20px #00000008; transition: transform 0.18s ease, box-shadow 0.18s ease; }
        .course-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px #17255414; }
        .course-card h2 { color: #172554; font-size: 18px; margin: 0 0 10px; }
        .course-card p { color: #64748b; font-size: 14px; line-height: 1.5; min-height: 42px; margin: 0 0 16px; }
        .count { display: inline-flex; align-items: center; padding: 8px 12px; border-radius: 999px; background: #f1f5f9; color: #334155; font-size: 13px; font-weight: bold; }
        .status-badge { display: inline-flex; align-items: center; margin-left: 6px; padding: 8px 12px; border-radius: 999px; background: #fff7ed; color: #c2410c; font-size: 12px; font-weight: bold; }
        .view-link { display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 40px; padding: 0 16px; border-radius: 9px; background: #2563eb; color: white; text-decoration: none; font-size: 14px; font-weight: bold; box-shadow: 0 4px 10px #2563eb33; transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease; }
        .view-link:hover { background: #1d4ed8; box-shadow: 0 6px 14px #2563eb44; transform: translateY(-1px); }
        .view-link:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
        .view-link:active { transform: translateY(0); }
        .manage-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .action-link, .delete-button { display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; color: #334155; text-decoration: none; font-size: 13px; font-weight: bold; cursor: pointer; transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease; }
        .action-link { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
        .action-link:hover { background: #dbeafe; box-shadow: 0 3px 8px #1d4ed822; transform: translateY(-1px); }
        .action-link:focus-visible, .delete-button:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
        .action-link:active, .delete-button:active { transform: translateY(0); }
        .delete-button { border-color: #fecdd3; background: #fff1f2; color: #be123c; }
        .delete-button:hover:not(:disabled) { background: #ffe4e6; }
        .delete-button:disabled { opacity: 0.5; cursor: not-allowed; }
        .manage-actions form { display: flex; margin: 0; }
        .course-status-form { grid-column: 1 / -1; }
        .status-button { display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 40px; padding: 0 12px; border: 1px solid #fed7aa; border-radius: 8px; background: #fff7ed; color: #c2410c; font-size: 13px; font-weight: bold; cursor: pointer; transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease; }
        .status-button:hover { background: #ffedd5; box-shadow: 0 3px 8px #c2410c22; transform: translateY(-1px); }
        .status-button:focus-visible { outline: 3px solid #fdba74; outline-offset: 2px; }
        .status-button:active { transform: translateY(0); }
        .status-button.reopen { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
        .status-button.reopen:hover { background: #dbeafe; box-shadow: 0 3px 8px #1d4ed822; }
        .primary-link { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border-radius: 9px; background: #2563eb; color: white; text-decoration: none; font-size: 14px; font-weight: bold; }
        .primary-link:hover { background: #1d4ed8; }
        @media (max-width: 768px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 20px; }
            .topbar { padding: 18px 20px; }
        }
    </style>
</head>
<body>
    @include('partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Courses</h1>
                <p>See how many students are enrolled in each course.</p>
            </div>
            <a class="primary-link" href="{{ route('courses.create') }}">+ Add Course</a>
        </header>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <section class="course-grid">
            @forelse($courses as $course)
                <article class="course-card">
                    <h2>{{ $course->code }}</h2>
                    <p>{{ $course->name }}</p>
                    <div class="count">
                        {{ $course->students_count }} student{{ $course->students_count === 1 ? '' : 's' }}
                        @if($course->is_closed)
                            <span class="status-badge">Closed Course</span>
                        @endif
                    </div>
                    <div class="course-actions">
                        @if($course->students_count > 0)
                            <a class="view-link" href="{{ route('courses.show', $course) }}">View Students</a>
                        @elseif(!$course->is_closed)
                            <a class="view-link" href="{{ route('students.create', ['course' => $course->code]) }}">Add Student</a>
                        @endif

                        <div class="manage-actions">
                            <a class="action-link" href="{{ route('courses.edit', $course) }}">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button class="delete-button" type="submit"
                                    @disabled($course->students_count > 0)
                                    title="{{ $course->students_count > 0 ? 'Move students to another course first' : 'Delete course' }}">
                                    Delete
                                </button>
                            </form>

                            <form class="course-status-form" action="{{ route('courses.toggle-status', $course) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="status-button {{ $course->is_closed ? 'reopen' : '' }}" type="submit">
                                    {{ $course->is_closed ? 'Reopen Course' : 'Close Course' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p>No courses have been added yet.</p>
            @endforelse
        </section>
    </main>
</body>
</html>
