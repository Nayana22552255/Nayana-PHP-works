<!DOCTYPE html>
<html class="overscroll-none" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Statement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-7xl mx-auto px-4 py-10">

        <div class="mb-8">
            <h1 class="text-3xl  font-bold text-slate-800">
                     Account Statement
            </h1>
            <p class="text-slate-500 mt-2">
                    view your banking transaction history
            </p>

        </div>

        <div class="grid grid-cols-1 mb:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-slate-500">
                                Account Number
                        </p>
                        <h2 class="text-2xl font-bold text-slate-800 mt-2">
                                {{ $account->account_number }}
                        </h2>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-slate-500">
                                 Current Balance
                        </p>
                        <h2 class="text-2xl font-bold text-green-600 mt-2">
                                ₹{{ number_format($account->balance,2) }}
                        </h2>

                </div>

        </div>

        
        <div class="bg-white rounded-xl shadow-sm p-6">

            <h2 class="text-xl font-semibold text-slate-800 mb-6">
                    Transaction History
            </h2>

            @if($transactions->count() > 0)

                <div class="overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead>
                                <tr class="bg-slate-100 text-slate-600 text-sm">
                                        <th class="p-4">Date</th>
                                        <th class="p-4">Type</th>
                                        <th class="p-4">Amount</th>
                                        <th class="p-4">Description</th>
                                        <th class="p-4">Balance After</th>
                                </tr>
                        </thead>

                        <tbody>

                             @foreach($transactions as $transaction)

                                <tr class="border-b border-slate-200 hover:bg-slate-50">

                                    <td class="p-4 text-sm text-slate-600">
                                            {{ $transaction->transaction_date }}
                                    </td>

                                    <td class="p-4">
                                             <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    {{ in_array($transaction->type, ['deposit', 'transfer_in']) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                            </span>
                                    </td>

                                    <td class="p-4 font-semibold text-slate-800">
                                             ₹{{ number_format($transaction->amount, 2) }}
                                    </td>

                                    <td class="p-4 text-sm text-slate-600">
                                            {{ $transaction->description }}
                                    </td>

                                    <td class="p-4 font-semibold text-slate-800">
                                            ₹{{ number_format($transaction->balance_after, 2) }}
                                    </td>

                                </tr>

                             @endforeach

                        </tbody>

                    </table>

                </div>

                    
                <div class="mt-6 border-t border-slate-200 pt-5">
                    {{ $transactions->links('pagination::tailwind') }}
                </div>

            @else

                <div class="bg-blue-50 text-blue-700 p-4 rounded-lg">
                         No transactions found.
                </div>

            @endif

        </div>

            
        <div class="text-center mt-6">

            <a href="{{ route('home') }}"
                class="text-gray-600 hover:text-blue-600
                        font-medium transition duration-200">
                        ← Back to Dashboard
            </a>
        </div>

    </div>
    
</body>
</html>