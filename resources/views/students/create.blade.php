
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | StudentHub</title>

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
            margin-bottom: 24px;
            padding: 20px 24px;
            background: linear-gradient(135deg, #ffffff, #f8fbff);
            border: 1px solid #e6edf7;
            border-left: 5px solid #2563eb;
            border-radius: 14px;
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

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 20px #00000008;
            max-width: 950px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h3 {
            font-size: 19px;
        }

        .form-heading p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .field.full {
            grid-column: span 2;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce2eb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .cancel {
            background: white;
            color: #475569;
            border-color: #cbd5e1;
        }

        .cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            box-shadow: 0 3px 8px #0f172a12;
        }

        .save {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 10px #2563eb33;
        }

        .save:hover {
            background: #1d4ed8;
            box-shadow: 0 6px 14px #2563eb44;
            transform: translateY(-1px);
        }

        .btn:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .btn:active {
            transform: translateY(0);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .topbar {
                padding: 18px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>

    @include('partials.sidebar')

    <main class="main">

        <div class="topbar">
            <h2>Add New Student</h2>
            <p>Register a new student into the system.</p>
        </div>

        <section class="form-card">

            <div class="form-heading">
                <h3>Student Information</h3>
                <p>Fill in the required information below.</p>
            </div>

            @if($errors->any())
                <div style="color:#dc2626; margin-bottom:20px;">
                    Please check the highlighted fields.
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="field">
                        <label>Student Number</label>
                        <input type="text" value="{{ $nextStudentNumber }}" readonly>
                        <small style="color:#64748b;font-size:12px;">Generated automatically when you save.</small>
                    </div>

                    <div class="field">
                        <label>Email Address *</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="student@email.com" required>
                        @error('email') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>First Name *</label>
                        <input type="text" name="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="Enter first name" required>
                        @error('first_name') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>Last Name *</label>
                        <input type="text" name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Enter last name" required>
                        @error('last_name') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>Course *</label>
                        <select name="course" required>
                            <option value="" disabled {{ old('course', request('course')) === '' ? 'selected' : '' }}>Select Course</option>
                            @foreach($courses as $courseCode => $courseName)
                                <option value="{{ $courseCode }}" {{ old('course', request('course')) === $courseCode ? 'selected' : '' }}>
                                    {{ $courseCode }} - {{ $courseName }}
                                </option>
                            @endforeach
                        </select>
                        @error('course') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>Year Level *</label>
                        <select name="year_level" required>
                            <option value="">Select Year Level</option>
                            @foreach(['1st Year', '2nd Year', '3rd Year', '4th Year'] as $year)
                                <option value="{{ $year }}" {{ old('year_level') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                        @error('year_level') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number"
                            value="{{ old('contact_number') }}"
                            placeholder="09XXXXXXXXX">
                        @error('contact_number') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field full">
                        <label>Address</label>
                        <textarea name="address" placeholder="Enter complete address">{{ old('address') }}</textarea>
                        @error('address') <span class="error">{{ $message }}</span> @enderror
                    </div>

                </div>

                <div class="buttons">
                    <a href="{{ route('students.index') }}" class="btn cancel">Cancel</a>
                    <button type="submit" class="btn save">Save Student</button>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
