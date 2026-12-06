
<?php

$error = $error ?? null;
$success = $success ?? null;
$csrfToken = $csrfToken ?? '';

function studentRegisterEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Registration | Classroom Attendance</title>

    <link rel="stylesheet" href="/css/student-register.css">
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <div class="register-header">

            <div class="register-logo">CA</div>

            <h2>Student Registration</h2>

            <p>Create your student account</p>

        </div>

        <?php if (!empty($error)): ?>
            <div class="message error-message">
                <?= studentRegisterEscape($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="message success-message">
                <?= studentRegisterEscape($success) ?>
            </div>
        <?php endif; ?>

        <form action="/register/student" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= studentRegisterEscape($csrfToken) ?>"
            >

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name same as id"
                    maxlength="150"
                    required
                >

            </div>

             <div class="form-group">

                <label for="admission_no">Admission No</label>

                <input
                    type="text"
                    id="admission_no"
                    name="admission_no"
                    placeholder="Enter your Admission number"
                    maxlength="150"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    maxlength="150"
                    required
                >

            </div>

            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    maxlength="20"
                    required
                >

            </div>

             <div class="form-group">

                <label for="gender">Gender</label>

                <select id="gender" name="gender" required>
                    <option value="">Select a gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>

            </div>
            <div class="form-group">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Choose a username"
                    minlength="4"
                    maxlength="100"
                    autocomplete="username"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <div class="password-box">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                    >
                        Show
                    </button>

                </div>

            </div>

            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <div class="password-box">

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="confirm_password"
                    >
                        Show
                    </button>

                </div>

            </div>

            <button type="submit" class="register-btn">
                Create student Account
            </button>

        </form>

        <div class="register-footer">

           

            <p>
                Already have an account?
                <a href="/login">Login here</a>
            </p>

        </div>

    </div>

</div>

<script src="/js/student-register.js"></script>

</body>
</html>
