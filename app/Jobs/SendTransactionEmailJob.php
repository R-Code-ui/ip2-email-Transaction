<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Mail\TransactionNotificationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTransactionEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Transaction $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function handle(): void
    {
        $transaction = Transaction::with('account.customer')
            ->find($this->transaction->id);

        if (!$transaction || !$transaction->account?->customer?->email) {
            return;
        }

        Mail::to($transaction->account->customer->email)
            ->send(new TransactionNotificationMail($transaction));
    }
}
