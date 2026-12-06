<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{asset('css/dashboard.css')}}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>
                    <center>Edu Point</center>
                    
                </h2>
                <p>
                   <center> Management System</center>
                </p>

            </div>

            <nav class="sidebar-menu">
               <!--<a href="{{route('dashboard')}}"  class="menu-item-active">
                    <span>🏠</span>
                    Dasshboard
                </a>-->

                <div class="menu-item disabled">
                    <a href="{{route('students.create')}}" class="menu-item">
                        <span>👨‍🎓</span>
                        Add student
                    </a>
                </div>

                <div class="menu-item disabled">
                    <a href="{{route('students.index')}}" class="menu-item">
                        <span>👨‍🎓</span>
                        View students
                    </a>
                </div>

            </nav>

            <div class="sidebar-footer">
                <form action="{{route('logout')}}" method="POST">
                    @csrf 
                <button type="submit" class="logout-button">
                    <span>⛔</span>
                    Logout
                </button>
                </form>
   

            </div>

        </aside>


        <main class="main-content">
            <header class="top-header">
                <div>
                    <h1>Admin Dashboard</h1>
                    <p>Welcome to Student Mangement system</p>
                </div>

                <div class="admin-profile">
                    <div class="profile-icon">
                            {{strtoupper(substr(auth()->user()->name, 0, 1))}}
                    </div>

                    <div class="profile details">
                        <h3>{{auth()->user()->name}}</h3>
                        <p>Administrator</p>

                    </div>

                </div>

            </header>

            <section class="welcome-section">
                <h2>welcome,{{auth()->user()->name}}!</h2>
                <p>Manage Your Student information easily from one place</p>

            </section>

            <section class="statistics-section">
                <div class="stat-card">
                    <div class="stat-icon blue">
                            👨‍🎓
                    </div>

                    <div class="stat-details">
                        <p>Total Students</p>
                        <h2>0</h2>

                    </div>

                </div>

                <div class="stat-card">
                    <div class="stat-icon-green">
                             ✓
                    </div>
                    <div class="stat-details">
                        <p>Active Students</p>
                        <h2>0</h2>

                    </div>

                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                         📚

                    </div>

                    <div class="stat-details">
                        <p>Available Modules</p>
                        <h2>1</h2>
                    </div>
                </div>

            </section>

            <section class="quik-actions">
                <h2>Quik Actions</h2>
                <div class="action-card">
                    <div>
                        <h3>Student Managment</h3>
                        <p>Add new student information to the system</p>
                    </div>

                    <a href="{{route('students.create')}}" class="back-button">Add Students</a>

                    <div>
                        <h3>View Students</h3>
                        <p>View all registered student information</p>
                    </div>
                    <a href="{{route('students.index')}}" class="back-button">
                        view Students
                    </a>

                </div>
            </section>

            <footer class="dashboard-footer">
                <p>
                    Student Mangement System
                    $copy; {{date('Y')}}
                </p>

            </footer>

        </main>

    </div>

   
</body>
</html>