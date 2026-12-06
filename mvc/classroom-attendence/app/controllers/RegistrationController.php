<?php

class RegistrationController extends Controller
{
    private $registrationModel;

    public function __construct()
    {
        $this->registrationModel = new Registration();
    }
    public function index()
    {
        $this->view('auth/register');
    }

    // Display teacher registration form
    public function teacherForm()
    {
        $this->view('auth/teacher_register', [
            'error' => null,
            'success' => null,
            'csrfToken' => Auth::csrfToken()
        ]);
    }

    // Display student registration form
    public function studentForm()
    {
        $this->view('auth/student_register', [
            'error' => null,
            'success' => null,
            'csrfToken' => Auth::csrfToken()
        ]);
    }

    // Process teacher registration
    public function registerTeacher()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register/teacher');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            $this->view('auth/teacher_register', [
                'error' => 'Invalid security token. Please try again.',
                'success' => null,
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];

        $error = $this->validateTeacher($data);

        if ($error !== null) {
            $this->view('auth/teacher_register', [
                'error' => $error,
                'success' => null,
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        try {
            $this->registrationModel->registerTeacher($data);

            $this->view('auth/teacher_register', [
                'error' => null,
                'success' => 'Teacher account created successfully. You can now log in.',
                'csrfToken' => Auth::csrfToken()
            ]);

        } catch (PDOException $e) {
            $message = $e->getCode() === '23505'
                ? 'Username already exists or this information is already registered.'
                : 'Registration failed. Please try again.';

            $this->view('auth/teacher_register', [
                'error' => $message,
                'success' => null,
                'csrfToken' => Auth::csrfToken()
            ]);
        }
    }

    // Process student registration
    public function registerStudent()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register/student');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            $this->view('auth/student_register', [
                'error' => 'Invalid security token. Please try again.',
                'success' => null,
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'admission_no' => trim($_POST['admission_no'] ?? ''),
            'gender' => trim($_POST['gender'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email'=>trim($_POST['email']?? ''),
            'address' => trim($_POST['address'] ?? '')
        ];

        $error = $this->validateStudent($data);

        if ($error !== null) {
            $this->view('auth/student_register', [
                'error' => $error,
                'success' => null,
                'csrfToken' => Auth::csrfToken()
            ]);

            return;
        }

        try {
            $this->registrationModel->registerStudent($data);

            $this->view('auth/student_register', [
                'error' => null,
                'success' => 'Student account created successfully. You can now log in.',
                'csrfToken' => Auth::csrfToken()
            ]);

        } catch (PDOException $e) {

    error_log("STUDENT REGISTRATION ERROR: " . $e->getMessage());

    echo "<h3>Student Registration Error</h3>";

    echo "<pre>";
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    exit;
}
    }

    // Validate teacher information
    private function validateTeacher($data)
    {
        if (
            $data['name'] === '' ||
            $data['username'] === '' ||
            $data['password'] === '' ||
            $data['confirm_password'] === '' ||
            $data['phone'] === '' ||
            $data['email'] === ''
        ) {
            return 'Please fill in all fields.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        if (strlen($data['username']) < 4) {
            return 'Username must contain at least 4 characters.';
        }

        if (strlen($data['password']) < 8) {
            return 'Password must contain at least 8 characters.';
        }

        if ($data['password'] !== $data['confirm_password']) {
            return 'Passwords do not match.';
        }

        if ($this->registrationModel->usernameExists($data['username'])) {
            return 'Username already exists. Please choose another.';
        }

        return null;
    }

    // Validate student information
    private function validateStudent($data)
    {
        if (
            $data['name'] === '' ||
            $data['admission_no'] === '' ||
            $data['email'] === ''||
            $data['phone'] === ''||
            $data['gender'] === ''||
            $data['username'] === '' ||
            $data['password'] === '' ||
            $data['confirm_password'] === '' 
        ) {
            return 'Please fill in all required fields.';
        }

        if (strlen($data['username']) < 4) {
            return 'Username must contain at least 4 characters.';
        }

        if (strlen($data['password']) < 8) {
            return 'Password must contain at least 8 characters.';
        }

        if ($data['password'] !== $data['confirm_password']) {
            return 'Passwords do not match.';
        }

        if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
            return 'Please select a valid gender.';
        }

        if ($this->registrationModel->usernameExists($data['username'])) {
            return 'Username already exists. Please choose another.';
        }

        return null;
    }
}

?>