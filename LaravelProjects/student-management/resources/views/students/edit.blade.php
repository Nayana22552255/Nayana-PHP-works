
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/student-edit.css') }}">
</head>

<body>

<div class="page-container">

    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $students->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Student ID</label>
            <input type="text"
                   name="student_id"
                   value="{{ old('student_id', $students->student_id) }}">

            @error('student_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $students->name) }}">

            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $students->email) }}">

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   value="{{ old('phone', $students->phone) }}">

            @error('phone')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Gender</label>

            <select name="gender">
                <option value="">Select Gender</option>

                <option value="Male"
                    {{ old('gender', $students->gender) == 'Male' ? 'selected' : '' }}>
                    Male
                </option>

                <option value="Female"
                    {{ old('gender', $students->gender) == 'Female' ? 'selected' : '' }}>
                    Female
                </option>

                <option value="Other"
                    {{ old('gender', $students->gender) == 'Other' ? 'selected' : '' }}>
                    Other
                </option>
            </select>

            @error('gender')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Course</label>
            <input type="text"
                   name="course"
                   value="{{ old('course', $students->course) }}">

            @error('course')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Address</label>
            <textarea name="address">{{ old('address', $students->address) }}</textarea>

            @error('address')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Update Student</button>

        <a href="{{ route('students.index') }}">Cancel</a>

    </form>

</div>

</body>
</html>
