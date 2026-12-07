<!DOCTYPE html>
<html class="overscroll-none" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home Page</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">
 
    <header class="bg-slate-300 border-b border-slate-200">

        <div class="w-full px-6">

            <div class=" flex flex-wrap items-center justify-between gap-4">
           
                <h1 class="text-xl font-bold text-black-700 py-5">
                                ABC BANK
                </h1>

                        
                <nav class="flex flex-wrap items-center gap-5 text-sm">

                        <a href="{{ route('home') }}"
                            class="py-5 text-black-700 border-b-2 border-red-700">
                                    Home
                        </a>

                        <a href="{{ route('deposit.form') }}"
                            class="py-5 text-black-700 hover:text-red-700">
                                    Deposit
                        </a>

                        <a href="{{ route('withdrawal.form') }}"
                            class="py-5 text-black-700 hover:text-red-700">
                                    Withdraw
                        </a>

                        <a href="{{ route('transfer.form') }}"
                            class="py-5 text-black-700 hover:text-red-700">
                                    Transfer
                        </a>

                        <a href="{{ route('statement') }}"
                            class="py-5 text-black-700 hover:text-red-700">
                                    Statement
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="py-5 text-black-700 hover:text-red-700">
                                                Logout
                                </button>
                        </form>

                </nav>

            </div>

        </div>

    </header>

    <main class="max-w-8xl mx-auto px-4 py-7">
            @if (session('success'))
                    <div class="max-w-4xl mx-auto mt-5 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
            @endif

            <div class="max-w-4xl mx-auto bg-white border border-slate-200 rounded-sm shadow-sm mt-10">

                <div class="px-5 py-4 border-b border-slate-200">

                        <h2 class="text-2xl font-semibold text-black-700">
                            Welcome {{ $user->name }} !
                        </h2>

                </div>

                <div class="grid grid-cols-3 px-5 py-3 border-b border-slate-200">

                    <div class="text-xs text-black-400 font-medium">
                            YOUR ID
                    </div>

                    <div class="col-span-2 text-sm text-black-600">
                            {{ $user->email }}
                    </div>

                </div>

                
                <div class="grid grid-cols-3 px-5 py-3 border-b border-slate-200">

                    <div class="text-xs text-black-400 font-medium">
                            YOUR BALANCE
                    </div>

                    <div class="col-span-2 text-sm text-black-600">
                            {{ number_format($account->balance,2) }} INR
                    </div>

                </div>

                  
                <div class="grid grid-cols-3 px-5 py-3">

                    <div class="text-xs text-black-400 font-medium">
                            ACCOUNT NO.
                    </div>

                    <div class="col-span-2 text-sm text-black-600">
                            {{ $account->account_number }}
                    </div>

                </div>

            </div>

       
    </main>

</body>
</html>