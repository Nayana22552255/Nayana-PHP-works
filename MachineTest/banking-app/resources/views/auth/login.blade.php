<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">

                <h2 class="text-3xl font-bold text-center text-blue-700 mb-3">
                            ABC BANK
                </h2>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 mt-7">

                    <div class="p-8">

                            <h4 class="text-xl font-semibold text-left text-slate-700 mb-8">
                                    Login to your Account
                            </h4>

                                @if (session('success'))
                                    <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-5">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-5">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <form action="{{ route('login') }}" method="POST">

                                    @csrf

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

                                            <div class="mb-6">

                                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                    Password
                                                </label>

                                                <input type="password"
                                                    name="password"
                                                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="Enter your password"
                                                    required>

                                            </div>

                                            <button type="submit"
                                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow transition duration-200">
                                                Login
                                            </button>

                                </form>

                                    <p class="text-center text-sm text-slate-600 mt-6">

                                        Don't have an account?

                                        <a href="{{ route('register') }}"
                                        class="text-blue-600 hover:text-blue-800 font-semibold">
                                            Register
                                        </a>

                                    </p>

                    </div>

        </div>

    </div>

</body>
</html>