<?php
namespace App\Exports;

use App\Models\GeneralSetting;
use App\Models\User;
use App\Models\Payout;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TransactionExport implements FromView
{
   

    public function view(): View
    {
        return view('exports.transactions-export', [
            'transactions' => Transaction::latest('id')->get(),
            'general' => GeneralSetting::first()
        ]);
    }
}
