<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Transfer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-xl mx-auto px-4 py-12">

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <h3 class="text-2xl font-bold text-slate-800 mb-2">
                    Money Transfer
            </h3>

            <p class="text-slate-500 mb-6">
                    Transfer money to another registered bank customer.
            </p>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-6">
                        @foreach ($errors->all() as $error)
                                <p class="mb-1">{{ $error }}</p>
                        @endforeach
                </div>
            @endif

            <form action="{{ route('transfer.store') }}" method="POST">
                @csrf

                <div class="mb-6">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                             Receiver Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter receiver's registered email"
                        value="{{ old('email') }}"
                        required
                        >

                </div>

                <div class="mb-6">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Transfer Amount (₹)
                    </label>

                    <input
                            type="number"
                            name="amount"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter amount"
                            min="0.01"
                            step="0.01"
                            value="{{ old('amount') }}"
                            required
                            >

                </div>

                <div class="mt-6 space-y-4">

                            
                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl
                                transition duration-200 shadow-md">
                                        Transfer  Money
                    </button>

                                  
                    <div class="text-center">

                        <a href="{{ route('home') }}"
                            class="text-gray-600 hover:text-blue-600
                            font-medium transition duration-200">
                                    ← Back to Dashboard
                        </a>
                    </div>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
