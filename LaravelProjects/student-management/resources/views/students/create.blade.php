<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add student</title>
    <link rel="stylesheet" href="{{asset('css/student.css')}}">
</head>
<body>
    <div class="page-container">
        <header class="page-header">
            <div>
                <h1>Add New Student</h1>
                <p>Enter Student Informations below.</p>
            </div>

            <a href="{{route('dashboard')}}" class="back-button">
                Back to dashboard
            </a>

        </header>

        <div class="form-container">
            <h2>Student Information</h2>

            @if (session('success'))
            <div class="success-message">
                {{session('success')}}

            </div>
            @endif

            
            @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>

            </div>
            @endif


            <form action="{{route('students.store')}}" method="POST">
                @csrf 
                <div class="form-grid">
                    <div class="form-group">
                        <label> Student ID</label>
                        <input type="text"
                                name="student_id"
                                value="{{old('student_id')}}"
                                placeholder="Example STU001"
                                required>

                    </div>

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text"
                                name="name"
                                value="{{old('name')}}"
                                placeholder="Enter Student Name"
                                required>

                    </div>

                       <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                    name="email"
                                    value="{{old('email')}}"
                                    placeholder="Enter email address"
                                    required>

                        </div>
                    <div class="form-group">
                            <label>Phone</label>
                            <input type="text"
                                    name="phone"
                                    value="{{old('phone')}}"
                                    placeholder="Enter Phone number"
                                    required>

                    </div>

                    <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male"{{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female"{{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>

                    </div>

                    <div class="form-group">
                            <label>Course</label>
                            <select name="course" required >
                                <option value="">Select Course</option>
                                <option value="BCA" {{old('course') == 'BCA' ? 'selected' : '' }}>BCA</option>
                                <option value="BSc Computer Science" {{old('course') == 'Bsc Computer Scienece' ? 'selected' : '' }}>Bsc Computer Science</option>
                                <option value="BCom" {{old('course') == 'BCom' ? 'selected' : '' }}>BCom</option>
                                <option value="BA" {{old('course') == 'BA' ? 'selected' : '' }}>BA</option>
                            </select>

                    </div>

                    <div class="form-group full-width">
                            <label>Address</label>
                            <textarea
                                    name="address"
                                    row="4"
                                    placeholder="Enter address"
                                    required>
                                    {{old('address')}}
                            </textarea>

                    </div>


                    <div class="form-button">
                        <button type="reset" class="reset-button">Clear</button>
                        <button type="submit" class="submit-button">Add Student</button>

                    </div>

                
            </form>

        </div>

    </div>
    
</body>
</html>