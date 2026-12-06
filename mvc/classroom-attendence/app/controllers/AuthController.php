
<?php

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Redirect users according to their role
    private function redirectByRole($role)
    {
        if ($role === 'admin') {
            $this->redirect('/dashboard');
        } elseif ($role === 'teacher') {
            $this->redirect('/teacher/dashboard');
        } elseif ($role === 'student') {
            $this->redirect('/student/dashboard');
        } else {
            Auth::logout();
            $this->redirect('/login');
        }
    }

    // Display login page
    public function login()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->redirectByRole($user['role']);
            return;
        }

        $this->view('auth/login', [
            'error' => null,
            'csrfToken' => Auth::csrfToken()
        ]);
    }

    // Process login
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            $this->view('auth/login', [
                'error' => 'Invalid security token. Please try again.',
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->view('auth/login', [
                'error' => 'Please enter username and password.',
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', [
                'error' => 'Invalid username or password.',
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        Auth::login($user);

        // Redirect according to user role
        $this->redirectByRole($user['role']);
        return;
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
