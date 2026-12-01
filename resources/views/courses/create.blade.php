<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | StudentHub</title>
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
        .topbar { margin-bottom: 24px; padding: 22px 26px; background: linear-gradient(135deg, #fff, #f8fbff); border: 1px solid #e6edf7; border-left: 5px solid #2563eb; border-radius: 14px; box-shadow: 0 5px 18px #1725540a; }
        .topbar h1 { margin: 0; color: #172554; font-size: 28px; }
        .topbar p { margin: 8px 0 0; color: #64748b; font-size: 14px; line-height: 1.5; }
        .form-card { max-width: 720px; padding: 28px; border-radius: 14px; background: white; box-shadow: 0 4px 20px #00000008; }
        .field { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        label { color: #334155; font-size: 13px; font-weight: bold; }
        input { width: 100%; min-height: 44px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
        input:focus { outline: 3px solid #bfdbfe; border-color: #2563eb; }
        .hint { color: #64748b; font-size: 12px; }
        .error { color: #dc2626; font-size: 12px; }
        .buttons { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px; margin-top: 26px; }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border: 1px solid transparent; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; cursor: pointer; }
        .button.secondary { border-color: #cbd5e1; background: white; color: #475569; }
        .button.primary { background: #2563eb; color: white; }
        .button:hover { filter: brightness(.96); }
        @media (max-width: 768px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 20px; }
            .topbar { padding: 18px 20px; }
            .form-card { padding: 22px; }
        }
    </style>
</head>
<body>
    @include('partials.sidebar')

    <main class="main">
        <header class="topbar">
            <h1>Add Course</h1>
            <p>Create a course so it can be selected when registering students.</p>
        </header>

        <section class="form-card">
            @if($errors->any())
                <p class="error">Please check the course information.</p>
            @endif

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="code">Course Code *</label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}"
                        maxlength="20" pattern="[A-Za-z0-9]+" placeholder="e.g. BSIT" required>
                    <span class="hint">Letters and numbers only. The code is saved in each student's record.</span>
                    @error('code') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="name">Course Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                        maxlength="255" placeholder="e.g. Bachelor of Science in Information Technology" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="buttons">
                    <a class="button secondary" href="{{ route('courses.index') }}">Cancel</a>
                    <button class="button primary" type="submit">Save Course</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
