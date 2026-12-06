
<?php

$routes = [

    'GET' => [
        '/' => ['AuthController', 'login'],
        '/login' => ['AuthController', 'login'],
        '/logout' => ['AuthController', 'logout'],
        '/dashboard' => ['DashboardController', 'index'],
        '/teacher/dashboard' => ['TeacherDashboardController', 'index'],
        '/register' => ['RegistrationController', 'index'],
        '/register/teacher'=>['RegistrationController','teacherForm'],
        '/register/student'=>['RegistrationController','studentForm'],

        ],

    'POST' => [
        '/login' => ['AuthController', 'authenticate'],
        '/register/teacher' => ['RegistrationController', 'registerTeacher'],
        '/register/student' => ['RegistrationController', 'registerStudent'],

    ]

];
