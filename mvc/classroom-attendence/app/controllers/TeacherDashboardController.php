
<?php

class TeacherDashboardController extends Controller
{
    public function index()
    {
        // Check whether the user is logged in
        if (!Auth::check()) {
            $this->redirect('/login');
            return;
        }

        // Only teachers can access this dashboard
        $user = Auth::user();

        if ($user['role'] !== 'teacher') {
            if ($user['role'] === 'admin') {
                $this->redirect('/dashboard');
            } else {
                $this->redirect('/login');
            }

            return;
        }

        echo "Teacher Dashboard Controller is working!";
    }
}
