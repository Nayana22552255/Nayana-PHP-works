<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view Students</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{asset('css/students-list.css')}}">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <div>
            <h1>Student Managemnet</h1>
            <p>view and manage all registered Students</p>
        </div>

        <div class="header-buttons">
            <a href="{{route('dashboard')}}" class="back-button">
                Dashboard
            </a>
            <a href="{{route('students.create')}}"  class="add-button">
                + Add Students
            </a>

        </div>

    </header>

    <div class="table-container">
        <div class="table-heading">
            <h2>Registered Students</h2>
            <span>Total Students: {{$students->total()}}</span>

        </div>

        <form action="{{route('students.index')}}" method="GET" class="search-form">
            <input type="text"
                    name="search"
                    value="{{request('search')}}"
                    placeholder="Search by ID, Name, Email, Course">
            <button type="submit">Search</button>
            <a href="{{route('students.index')}}" class="clear-button"> Clear </a>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Course</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                    <tr>
                        <td>{{$student->student_id}}</td>
                        <td>{{$student->name}}</td>
                        <td>{{$student->email}}</td>
                        <td>{{$student->phone}}</td>
                        <td>{{$student->gender}}</td>
                        <td>{{$student->course}}</td>
                        <td>{{$student->address ?? 'N/A'}}</td>
                        <td>
                            <a href="{{route('students.edit',$student->id)}}" class="edit-btn">Edit</a>

                            <form action="{{route('students.destroy', $student->id)}}" method="POST"  style="dipsplay: inline"  onsubmit="return confirm('Are you sure you want to delete this student? ')">
                                @csrf 
                                @method('DELETE')

                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty

                <tr>
                    <td colspan="8" class="empty-message">
                        No students found
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>

        </div>


        
        
       <div class="mt-5 flex justify-center">
        {{ $students->links('pagination::tailwind') }}
        </div>

    </div>

</div>
    
</body>
</html>