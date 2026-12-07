<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;


class TransactionController extends Controller
{
  
    public function depositForm()
    {
        return view('transactions.deposit');
    }

   
    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0|decimal:0,2',
        ]);

        DB::transaction(function () use ($validated) {

            $account = Account::where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $amount = round((float) $validated['amount'], 2);
            $balance = round((float) $account->balance, 2);
            $newBalance = round($balance + $amount, 2);

            $account->update([
                'balance' => number_format($newBalance, 2, '.', ''),
            ]);

            Transaction::create([
                'account_id' => $account->id,
                'type' => 'deposit',
                'amount' => number_format($amount, 2, '.', ''),
                'balance_after' => number_format($newBalance, 2, '.', ''),
                'description' => 'Cash deposit',
                'transaction_date'=>now(),
            ]);
        });

        return redirect()->route('home')->with('success', 'Money deposited successfully!');
    }

    public function withdrawalForm()
    {
        return view('transactions.withdrawal');
    }

    public function withdrawal(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0|decimal:0,2',
        ]);

        DB::transaction(function () use ($validated) {

            $account = Account::where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $amount = round((float) $validated['amount'], 2);
            $balance = round((float) $account->balance, 2);

            if ($amount > $balance) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Insufficient account balance.',
                ]);
            }

            $newBalance = round($balance - $amount, 2);

            $account->update([
                'balance' => number_format($newBalance, 2, '.', ''),
            ]);

            Transaction::create([
                'account_id' => $account->id,
                'type' => 'withdrawal',
                'amount' => number_format($amount, 2, '.', ''),
                'balance_after' => number_format($newBalance, 2, '.', ''),
                'description' => 'Cash withdrawal',
                'transaction_date'=>now(),
            ]);
        });

        return redirect()->route('home') ->with('success', 'Money withdrawn successfully!');
    }

    public function transferForm()
    {
        return view('transactions.transfer');
    }

    public function transfer(Request $request)
    {
        $validated=$request->validate([
            'email'=>'required|email|exists:users,email',
            'amount'=>'required|numeric|gt:0|decimal:0,2',
        ]);
        $senderId = Auth::id();
        $reference=(string) Str::uuid();

        DB::transaction(function () use($validated,$senderId,$reference){
            $receiver=User::where('email',$validated['email'])->firstOrFail();

            if($receiver->id === $senderId){
                throw ValidationException::withMessages([
                    'email'=>'You cannot transfer money to your own account',
                ]);
            }

        $accounts=Account::whereIn('user_id',[$senderId,$receiver->id])
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('user_id');

        $senderAccount=$accounts->get($senderId);
        $receiverAccount=$accounts->get($receiver->id);

        if(!$senderAccount || !$receiverAccount)
            {
                throw ValidationException::withMessages([
                    'email'=>'Sender or receiver bank account was not found',
                ]);
            }
        $amount = round((float) $validated['amount'], 2);
        $senderBalance = round((float) $senderAccount->balance, 2);
        $receiverBalance = round((float) $receiverAccount->balance, 2);

        if ($senderBalance < $amount) {
            throw ValidationException::withMessages([
                'amount'=>'Insufficient account balance',
            ]);
        }

        $senderNewBalance = round($senderBalance - $amount, 2);
        $receiverNewBalance = round($receiverBalance + $amount, 2);
        $senderAccount->update([
            'balance'=> number_format($senderNewBalance, 2, '.', ''),
        ]);
        $receiverAccount->update([
            'balance'=> number_format($receiverNewBalance, 2, '.', ''),
        ]);

      
        Transaction::create([
            'account_id'=> $senderAccount->id,
            'type'=> 'transfer_out',
            'amount'=> number_format($amount, 2, '.', ''),
            'balance_after'=> number_format($senderNewBalance, 2, '.', ''),
            'description'=> 'Money transferred to ' . $receiver->email,
            'reference'=> $reference,
            'transaction_date'=> now(),
        ]);

        Transaction::create([
            'account_id'=> $receiverAccount->id,
            'type'=> 'transfer_in',
            'amount'=> number_format($amount, 2, '.', ''),
            'balance_after'=> number_format($receiverNewBalance, 2, '.', ''),
            'description'=> 'Money received from ' . Auth::user()->email,
            'reference'=> $reference,
            'transaction_date'=> now(),
        ]);
    });

    return redirect()->route('home') ->with('success', 'Money transferred successfully!');


    }

    public function statement()
    {
    $account= Auth::user()->account;

    $transactions= Transaction::where('account_id',$account->id)
                    ->orderBy('transaction_date','desc')
                    ->paginate(4);
    return view('transactions.statement', compact('account','transactions'));
    }
}
