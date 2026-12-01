<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | StudentHub</title>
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
        .page-heading { margin-bottom: 24px; padding: 22px 26px; background: linear-gradient(135deg, #fff, #f8fbff); border: 1px solid #e6edf7; border-left: 5px solid #2563eb; border-radius: 14px; box-shadow: 0 5px 18px #1725540a; }
        .page-heading h1 { margin: 0; color: #172554; font-size: 28px; }
        .page-heading p { margin: 8px 0 0; color: #64748b; font-size: 14px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 22px; }
        .stat-card, .chart-card { padding: 22px; background: white; border: 1px solid #e6edf7; border-radius: 14px; box-shadow: 0 4px 20px #00000008; }
        .stat-label { color: #64748b; font-size: 13px; font-weight: bold; }
        .stat-value { display: block; margin-top: 10px; color: #172554; font-size: 32px; font-weight: bold; }
        .chart-card h2 { margin: 0 0 20px; color: #172554; font-size: 20px; }
        .chart-row { margin-bottom: 18px; }
        .chart-label { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 8px; font-size: 13px; }
        .chart-label span { color: #334155; }
        .chart-label strong { color: #172554; }
        .bar-track { height: 12px; overflow: hidden; border-radius: 999px; background: #e2e8f0; }
        .bar-fill { height: 100%; min-width: 0; border-radius: inherit; background: linear-gradient(90deg, #2563eb, #60a5fa); }
        .empty { color: #64748b; font-size: 14px; }
        @media (max-width: 768px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 20px; }
            .page-heading { padding: 18px 20px; }
        }
    </style>
</head>
<body>
    @include('partials.sidebar')

    <main class="main">
        <header class="page-heading">
            <h1>Dashboard</h1>
            <p>Overview of students and course enrollment.</p>
        </header>

        <section class="stats">
            <article class="stat-card">
                <span class="stat-label">Total Students</span>
                <strong class="stat-value">{{ $totalStudents }}</strong>
            </article>
            <article class="stat-card">
                <span class="stat-label">Total Courses</span>
                <strong class="stat-value">{{ $totalCourses }}</strong>
            </article>
        </section>

        <section class="chart-card">
            <h2>Enrollment by Course</h2>
            @forelse($courses as $course)
                <div class="chart-row">
                    <div class="chart-label">
                        <span>{{ $course->code }} — {{ $course->name }}</span>
                        <strong>{{ $course->students_count }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ $course->students_count / $maxEnrollment * 100 }}%"></div>
                    </div>
                </div>
            @empty
                <p class="empty">No courses have been added yet.</p>
            @endforelse
        </section>
    </main>
</body>
</html>
