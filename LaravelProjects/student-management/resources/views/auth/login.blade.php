<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login</title>
        <link rel="stylesheet" href="{{asset('css/login.css')}}">
    </head>

    <div class="login-container">
        <div class="login-card">

            <div class="login-header">
                <h1>
                    Student Management
                </h1>
                <p>Admin Login</p>

            </div>

            @if($errors->any())
            <div class="error-message">
                    {{$errors->first()}}
            </div>
            @endif

            <form action="{{route('login.authenticate')}}" method="POST">
                @csrf 
                <div class="form-group">
                    <label>Email Address</label>

                    <input type="email"
                            name="email"
                            value="{{old('email')}}"
                            placeholder="Enter your email"
                            required>

                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password"
                            name="password"
                            placeholder="enter your password"
                            required>

                </div>

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>

        </div>

    </div>
</html>
