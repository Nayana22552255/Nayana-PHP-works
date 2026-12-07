<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cash Withdrawal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-xl mx-auto px-4 py-12">

         <div class="bg-white rounded-2xl shadow-lg p-8">

                <h3 class="text-2xl font-bold text-slate-800 mb-6">
                        Cash Withdrawal
                </h3>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-6">
                            @foreach ($errors->all() as $error)
                                <p class="mb-1">{{ $error }}</p>
                            @endforeach
                    </div>
                @endif

                <form action="{{ route('withdrawal.store') }}" method="POST">
                    @csrf
                        <div class="mb-6">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Amount (₹)
                            </label>

                            <input type="number"
                                    name="amount"
                                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('amount') }}"
                                    placeholder="Enter withdrawal amount"
                                    required>

                            </div>



                            <div class="mt-6 space-y-4">

                                <button
                                        type="submit"
                                        class="w-full bg-blue-500 hover:bg-blue-600
                                            text-white font-semibold py-4 rounded-xl
                                            transition duration-200 shadow-md">
                                            withdraw Money
                                </button>

                                <div class="text-center">
                                    <a href="{{ route('home') }}"
                                                class="text-gray-600 hover:text-blue-600
                                                font-medium transition duration-200" >
                                            <- Back to Dashboard
                                    </a>

                                </div>

                            </div>
                </form>

        </div>

    </div>

</body>
</html>
