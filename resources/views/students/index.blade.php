
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #20283a;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-label {
            color: #94a3b8;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            padding: 22px 26px;
            background: linear-gradient(135deg, #ffffff, #f8fbff);
            border: 1px solid #e6edf7;
            border-radius: 15px;
            box-shadow: 0 5px 18px #1725540a;
        }

        .topbar h2 {
            color: #172554;
            font-size: 28px;
            line-height: 1.2;
            letter-spacing: -0.4px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .profile {
            flex-shrink: 0;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e40af;
            padding: 10px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px #00000008;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .content-header h3 {
            color: #172554;
            font-size: 20px;
        }

        .content-header p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(200px, 1fr) minmax(180px, 260px) auto auto;
            align-items: end;
            gap: 12px;
            margin-bottom: 22px;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e6edf7;
            border-radius: 12px;
        }

        .filter-field label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 12px;
            font-weight: bold;
        }

        .filter-field input,
        .filter-field select {
            width: 100%;
            min-height: 42px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-size: 14px;
        }

        .filter-button,
        .clear-filter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .filter-button {
            background: #2563eb;
            color: white;
        }

        .filter-button:hover {
            background: #1d4ed8;
        }

        .clear-filter {
            border-color: #cbd5e1;
            background: white;
            color: #475569;
        }

        .clear-filter:hover {
            background: #f1f5f9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            text-align: left;
            font-size: 12px;
            padding: 16px 12px;
            text-transform: uppercase;
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        .student-name {
            font-weight: bold;
            color: #1e293b;
        }

        .student-number {
            color: #64748b;
        }

        .empty {
            text-align: center;
            padding: 50px 15px;
            color: #94a3b8;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 8px;
            white-space: nowrap;
        }

        .action-buttons form {
            margin: 0;
            display: flex;
        }

        .edit-btn,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .edit-btn {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .delete-btn {
            background: #fff1f2;
            color: #dc2626;
            border-color: #fecdd3;
        }

        .edit-btn:hover {
            background: #bfdbfe;
            box-shadow: 0 3px 8px #1d4ed822;
            transform: translateY(-1px);
        }

        .delete-btn:hover {
            background: #ffe4e6;
            box-shadow: 0 3px 8px #dc262622;
            transform: translateY(-1px);
        }

        .edit-btn:focus-visible,
        .delete-btn:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .edit-btn:active,
        .delete-btn:active {
            transform: translateY(0);
        }

        .pagination {
            margin-top: 20px;
        }

        /* FLOATING NOTIFICATION */
        .toast {
            position: fixed;
            top: 25px;
            right: 25px;
            min-width: 290px;
            max-width: 400px;
            padding: 16px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 14px;
            font-weight: 500;
            z-index: 99999;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.4s ease forwards;
        }

        .toast.success {
            background: #16a34a;
        }

        .toast-icon {
            background: rgba(255,255,255,0.2);
            width: 27px;
            height: 27px;
            min-width: 27px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .toast.hide {
            animation: slideOut 0.4s ease forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(120%);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
                padding: 20px;
            }

            .content-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }

            .toast {
                right: 15px;
                left: 15px;
                min-width: auto;
            }
        }

        @media (max-width: 520px) {
            .filters {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- FLOATING SUCCESS NOTIFICATION -->
    @if(session('success'))
        <div id="toast" class="toast success">
            <span class="toast-icon">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @include('partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <h2>Student Management</h2>
                <p>Manage and organize your student records.</p>
            </div>

            <div class="profile">Administrator</div>
        </div>

        <section class="content">

            <div class="content-header">
                <div>
                    <h3>Student Records</h3>
                    <p>View and manage all registered students.</p>
                </div>
            </div>

            <form class="filters" action="{{ route('students.index') }}" method="GET">
                <div class="filter-field">
                    <label for="search">Search students</label>
                    <input id="search" type="search" name="search" value="{{ $search }}"
                        placeholder="Name, student number, or email">
                </div>

                <div class="filter-field">
                    <label for="course">Filter by course</label>
                    <select id="course" name="course">
                        <option value="">All courses</option>
                        @foreach($courses as $courseCode => $courseName)
                            <option value="{{ $courseCode }}" {{ $selectedCourse === $courseCode ? 'selected' : '' }}>
                                {{ $courseCode }} - {{ $courseName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="filter-button" type="submit">Search</button>
                <a class="clear-filter" href="{{ route('students.index') }}">Clear</a>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student Number</th>
                            <th>Student Name</th>
                            <th>Email Address</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="student-number">
                                    {{ $student->student_number }}
                                </td>

                                <td class="student-name">
                                    {{ $student->first_name }}
                                    {{ $student->last_name }}
                                </td>

                                <td>{{ $student->email }}</td>

                                <td>{{ $student->course }}@if(isset($courses[$student->course])) - {{ $courses[$student->course] }}@endif</td>

                                <td>{{ $student->year_level }}</td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('students.edit', $student->id) }}"
                                           class="edit-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No student records found.
                                    <br><br>
                                    Click "Add Student" to register your first student.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $students->links() }}
            </div>

        </section>

    </main>

    <!-- AUTO HIDE NOTIFICATION -->
    <script>
        const toast = document.getElementById('toast');

        if (toast) {
            setTimeout(() => {
                toast.classList.add('hide');

                setTimeout(() => {
                    toast.remove();
                }, 400);

            }, 3000);
        }
    </script>

</body>
</html>
