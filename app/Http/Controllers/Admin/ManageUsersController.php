<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\DynamicCompression;
use App\Models\GeneralSetting;
use App\Models\NotificationLog;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ManageUsersController extends Controller {
    public function allUsers() {
        $pageTitle    = 'All Users';
        $emptyMessage = 'No user found';
        $users        = User::orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function activeUsers() {
        $pageTitle    = 'Active Users';
        $emptyMessage = 'No active user found';
        $users        = User::active()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function bannedUsers() {
        $pageTitle    = 'Banned Users';
        $emptyMessage = 'No banned user found';
        $users        = User::banned()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function emailUnverifiedUsers() {
        $pageTitle    = 'Email Unverified Users';
        $emptyMessage = 'No email unverified user found';
        $users        = User::emailUnverified()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }
    public function emailVerifiedUsers() {
        $pageTitle    = 'Email Verified Users';
        $emptyMessage = 'No email verified user found';
        $users        = User::emailVerified()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function smsUnverifiedUsers() {
        $pageTitle    = 'SMS Unverified Users';
        $emptyMessage = 'No sms unverified user found';
        $users        = User::smsUnverified()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function smsVerifiedUsers() {
        $pageTitle    = 'SMS Verified Users';
        $emptyMessage = 'No sms verified user found';
        $users        = User::smsVerified()->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function usersWithBalance() {
        $pageTitle    = 'Users With Balance';
        $emptyMessage = 'No users with the balance found';
        $users        = User::where('balance', '!=', 0)->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function usersFree() {
        $pageTitle    = 'Free Users';
        $emptyMessage = 'No free users found';
        $users        = User::where('plan_id', 0)->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function stockiest() {
        $pageTitle    = 'Stockiest Users';
        $emptyMessage = 'No stockiest users found';
        $users        = User::where('stockiest', 1)->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));
    }

    public function neverSponsor() {
        $pageTitle              = 'Never Sponsor Users';
        $emptyMessage           = 'Never sponsor user not found';
        $allUserId              = User::where('stockiest', 0)->orderBy('id', 'asc')->pluck('id')->toArray();
        $lastSixMonthRefUsersId = User::where('stockiest', 0)->orderBy('ref_id', 'asc')->where('created_at', '>=', now()->subMonths(6))->select('ref_id')->distinct()->pluck('ref_id')->toArray();
        $userId                 = array_diff($allUserId, $lastSixMonthRefUsersId);
        $users                  = User::whereIn('id', $userId)->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.users.list', compact('pageTitle', 'emptyMessage', 'users'));

    }

    public function search(Request $request, $scope) {
        $search = $request->search;
        $users  = User::where(function ($user) use ($search) {
            $user->where('username', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%");
        });

        if ($scope == 'active') {
            $pageTitle = 'Active ';
            $users     = $users->where('status', 1);
        } else if ($scope == 'banned') {
            $pageTitle = 'Banned';
            $users     = $users->where('status', 0);
        } else if ($scope == 'emailUnverified') {
            $pageTitle = 'Email Unverified ';
            $users     = $users->where('ev', 0);
        } else if ($scope == 'smsUnverified') {
            $pageTitle = 'SMS Unverified ';
            $users     = $users->where('sv', 0);
        } else if ($scope == 'withBalance') {
            $pageTitle = 'With Balance ';
            $users     = $users->where('balance', '!=', 0);
        } else {
            $pageTitle = '';
        }

        $users = $users->paginate(getPaginate());
        $pageTitle .= 'User Search Results for "' . $search . '"';
        $emptyMessage = 'No user found';

        return view('admin.users.list', compact('pageTitle', 'search', 'scope', 'emptyMessage', 'users'));
    }

    public function detail($id) {
        $general          = GeneralSetting::first();
        $user             = User::findOrFail($id);
        $pageTitle        = 'User Details ' . $user->unique_id;
        $totalDeposit     = Deposit::where('user_id', $user->id)->where('status', 1)->sum('amount');
        $totalWithdraw    = Withdrawal::where('user_id', $user->id)->where('status', 1)->sum('amount');
        $totalTransaction = Transaction::where('user_id', $user->id)->count();
        $countries        = getCountryList();

        return view('admin.users.detail', compact('pageTitle', 'user', 'totalDeposit', 'totalWithdraw', 'totalTransaction', 'countries'));
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $oldUsername = $user->username;

        $countryData  = getCountryList();
        $countryArray = (array) $countryData;
        $countries    = implode(',', array_keys($countryArray));
        $countryCode  = $request->country;
        $country      = $countryData->$countryCode->country;
        $dialCode     = $countryData->$countryCode->dial_code;

        $password_validation = Password::min(6);
        $request->validate([
            'firstname' => 'required',
            'lastname'  => 'required',
            'email'     => 'required',
            'username'  => 'required|unique:users,username,' . $user->id,
            'mobile'    => 'required',
            'country'   => 'required|in:' . $countries,
            'password'  => ['nullable', $password_validation],
        ]);

        DB::beginTransaction();
        try {
            $user->country_code      = $countryCode;
            $user->mobile            = $dialCode . $request->mobile;
            $user->username          = $request->username;
            $user->firstname         = $request->firstname;
            $user->lastname          = $request->lastname;
            $user->email             = $request->email;
            $user->telegram_username = $request->telegram_username;
            $user->password          = Hash::make($request->password);

            $user->address = [
                'address' => $request->address,
                'city'    => $request->city,
                'state'   => $request->state,
                'zip'     => $request->zip,
                'country' => @$country,
            ];

            $user->status = $request->status ? 1 : 0;
            $user->ev     = $request->ev ? 1 : 0;
            $user->sv     = $request->sv ? 1 : 0;
            $user->ts     = $request->ts ? 1 : 0;
            $user->save();

            // Update user placement and referral
            User::where('placement', $oldUsername)->update([
                'placement' => $user->username
            ]);
            User::where('referral', $oldUsername)->update([
                'referral' => $user->username
            ]);

            // Update dynamic Compressions table
            DynamicCompression::where('username', $oldUsername)->update([
                'username' => $user->username
            ]);
            DynamicCompression::where('placement', $oldUsername)->update([
                'placement' => $user->username
            ]);
            DynamicCompression::where('placement_origin', $oldUsername)->update([
                'placement_origin' => $user->username
            ]);

            DB::commit();

            $notify[] = ['success', 'User details updated successfully'];
            return redirect()->back()->withNotify($notify);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function addSubBalance(Request $request, $id) {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required',
        ]);

        $user    = User::findOrFail($id);
        $amount  = $request->amount;
        $general = GeneralSetting::first(['cur_text', 'cur_sym']);
        $trx     = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $user->balance += $amount;

            $transaction->trx_type = '+';
            $transaction->remark   = 'balance_add';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', $general->cur_sym . $amount . ' added successfully'];
        } else {
            if ($amount > $user->balance) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }

            $user->balance -= $amount;
            $transaction->trx_type = '-';
            $transaction->remark   = 'balance_sub';
            $notifyTemplate        = 'BAL_SUB';
            $notify[]              = ['success', $general->cur_sym . $amount . ' subtracted successfully'];
        }

        $user->save();

        $transaction->user_id      = $user->id;
        $transaction->amount       = $amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx          = $trx;
        $transaction->details      = $request->remark;
        $transaction->save();

        notify($user, $notifyTemplate, [
            'trx'          => $trx,
            'amount'       => showAmount($amount),
            'currency'     => $general->cur_text,
            'remark'       => $request->remark,
            'post_balance' => showAmount($user->balance),
        ]);

        return back()->withNotify($notify);
    }
    public function addSubBv(Request $request, $id) {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
        ]);

        $user   = User::findOrFail($id);
        $amount = $request->amount;

        if ($request->act == 'add') {
            $user->bv_amount += $amount;
            $notifyTemplate = 'BV_ADD';
            $notify[]       = ['success', $amount . 'BV added successfully'];
        } else {
            if ($amount > $user->bv_amount) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }
            $user->bv_amount -= $amount;
            $notifyTemplate = 'BV_SUB';
            $notify[]       = ['success', $amount . 'BV subtracted successfully'];
        }

        $user->save();
        notify($user, $notifyTemplate, [
            'amount' => showAmount($amount),
        ]);

        return back()->withNotify($notify);
    }

    public function userLoginHistory($id) {
        $user         = User::findOrFail($id);
        $pageTitle    = 'Login History of ' . $user->username;
        $emptyMessage = 'No login history found';
        $loginLogs    = $user->loginLogs()->orderBy('id', 'desc')->with('user')->paginate(getPaginate());

        return view('admin.users.logins', compact('pageTitle', 'emptyMessage', 'loginLogs'));
    }

    public function makeStockiest(Request $request, $id) {
        $request->validate([
            'stockiest_code' => 'required|unique:users,stockiest_code,' . $id,
        ]);

        $user = User::findOrFail($id);
        if (!$user->stockiest) {
            $user->stockiest_code = $request->stockiest_code;
            $user->stockiest      = 1;
        } else {
            $user->stockiest      = 0;
            $user->stockiest_code = NULL;
        }
        $user->save();

        $notify[] = ['success', 'Stockiest status changed successfully'];
        return back()->withNotify($notify);
    }

    public function showNotificationSingleForm($id) {
        $user      = User::findOrFail($id);
        $pageTitle = 'Send Notification to ' . $user->username;

        return view('admin.users.notification_single', compact('pageTitle', 'user'));
    }

    public function sendNotificationSingle(Request $request, $id) {
        $request->validate([
            'message' => 'required|string',
            'subject' => 'required|string',
        ]);

        $user = User::findOrFail($id);
        notify($user, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $notify[] = ['success', 'Notification sent successfully'];
        return back()->withNotify($notify);
    }

    public function transactions(Request $request, $id) {
        $user      = User::findOrFail($id);
        $search    = '';
        $pageTitle = 'User Transactions : ' . $user->username;
        if ($request->search) {
            $search       = $request->search;
            $pageTitle    = 'Transaction Search Results for "' . $user->username . '"';
            $transactions = $user->transactions()->where('trx', $search)->with('user')->orderBy('id', 'desc')->paginate(getPaginate());
        }
        $emptyMessage = 'No transactions';
        $transactions = $user->transactions()->with('user')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.reports.transactions', compact('pageTitle', 'user', 'transactions', 'emptyMessage'));
    }

    public function deposits(Request $request, $id) {
        $user      = User::findOrFail($id);
        $userId    = $user->id;
        $search    = '';
        $pageTitle = 'User Deposit : ' . $user->username;
        if ($request->search) {
            $search    = $request->search;
            $pageTitle = 'Deposit Search Results "' . $user->username . '"';
            $deposits  = $user->deposits()->where('trx', $search)->orderBy('id', 'desc')->paginate(getPaginate());
        }

        $deposits     = $user->deposits()->orderBy('id', 'desc')->with(['gateway', 'user'])->paginate(getPaginate());
        $scope        = 'all';
        $emptyMessage = 'No deposit found';
        return view('admin.deposit.log', compact('pageTitle', 'user', 'deposits', 'emptyMessage', 'userId', 'scope'));
    }

    public function withdrawals(Request $request, $id) {
        $user      = User::findOrFail($id);
        $pageTitle = 'Withdrawals of ' . $user->username;
        $search    = '';
        if ($request->search) {
            $search      = $request->search;
            $pageTitle   = 'Search User Withdrawals : ' . $user->username;
            $withdrawals = $user->withdrawals()->where('trx', 'like', "%$search%")->orderBy('id', 'desc')->paginate(getPaginate());
        }
        $withdrawals  = $user->withdrawals()->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'No withdrawals';
        $userId       = $user->id;
        return view('admin.withdraw.withdrawals', compact('pageTitle', 'user', 'withdrawals', 'emptyMessage', 'userId'));
    }

    public function showNotificationAllForm() {
        $pageTitle = 'Send Notification to All Users';
        return view('admin.users.notification_all', compact('pageTitle'));
    }

    public function sendNotificationAll(Request $request) {
        $request->validate([
            'message' => 'required',
            'subject' => 'required',
        ]);

        foreach (User::where('status', 1)->where('ev', 1)->where('sv', 1)->cursor() as $user) {
            notify($user, 'DEFAULT', [
                'subject' => $request->subject,
                'message' => $request->message,
            ]);
        }

        $notify[] = ['success', 'Notification sent to all users successfully'];
        return back()->withNotify($notify);
    }

    public function login($id) {
        $user = User::findOrFail($id);
        Auth::login($user);
        return redirect()->route('user.home');
    }

    public function notificationLog($id) {
        $user         = User::findOrFail($id);
        $pageTitle    = 'Notification Sent to ' . $user->username;
        $logs         = NotificationLog::where('user_id', $id)->with('user')->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'No notification log found';
        return view('admin.users.email_log', compact('pageTitle', 'logs', 'emptyMessage', 'user'));
    }
}
