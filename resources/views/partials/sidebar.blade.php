<aside class="sidebar">
    <div class="brand">Student<span>Hub.</span></div>
    <div class="menu-label">MAIN MENU</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ▧ &nbsp; Dashboard
        </a>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index', 'students.edit') ? 'active' : '' }}">
            ▦ &nbsp; Records
        </a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            ▤ &nbsp; Courses
        </a>
        <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">
            ＋ &nbsp; Add Student
        </a>
    </nav>
</aside>
