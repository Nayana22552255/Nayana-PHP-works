<!DOCTYPE html>
<html class='overscrolll-none' lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">
                <h2 class="text-3xl font-bold text-center text-blue-700 mb-5">
                    ABC BANK
                </h2>

            <div class="bg-white rounded-2xl shadow-lg border border-slate-200">

                    <div class="p-8">

                                <h4 class="text-xl font-semibold text-left text-slate-700 mb-3">
                                    Create New Account
                                </h4>

                            @if ($errors->any())
                                <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-5">

                                    <ul class="list-disc pl-5 mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>

                                </div>
                            @endif

                                <form action="{{ route('register.submit') }}" method="POST">

                                    @csrf

                                        <div class="mb-5">

                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Name
                                            </label>

                                            <input type="text"
                                                name="name"
                                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Enter your full name"
                                                value="{{ old('name') }}"
                                                required>

                                        </div>

                                        <div class="mb-5">

                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Email Address
                                            </label>

                                            <input type="email"
                                                name="email"
                                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Enter your email address"
                                                value="{{ old('email') }}"
                                                required>

                                        </div>

                                        <div class="mb-5">

                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Password
                                            </label>

                                            <input type="password"
                                                name="password"
                                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Enter your password"
                                                required>

                                        </div>

                                        <div class="mb-5">

                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Confirm Password
                                            </label>

                                            <input type="password"
                                                name="password_confirmation"
                                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Confirm your password"
                                                required>

                                        </div>

                                        <div class="flex items-center gap-2 mb-6">

                                            <input type="checkbox"
                                                name="terms"
                                                value="1"
                                                class="w-4 h-4 accent-blue-600 cursor-pointer"
                                                required>

                                            <label class="text-sm text-slate-600">
                                                I agree to the terms and conditions
                                            </label>

                                        </div>

                                            <button type="submit"
                                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow transition duration-200">
                                                Create New Account
                                            </button>

                                </form>

                                <p class="text-center text-sm text-slate-600 mt-6">

                                    Already have an account?

                                    <a href="{{ route('login') }}"
                                    class="text-blue-600 hover:text-blue-800 font-semibold">
                                        Login
                                    </a>

                                </p>

                    </div>

            </div>

    </div>

</body>
</html>