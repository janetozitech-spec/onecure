<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\CommissionLog;
use App\Models\Deposit;
use App\Models\Recharge;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller {

    public function dashboard() {
        $pageTitle = 'Dashboard';

        // User Info
        $widget['total_users']            = User::count();
        $widget['active_users']           = User::where('status', 1)->count();
        $widget['email_unverified_users'] = User::where('ev', 0)->count();
        $widget['sms_unverified_users']   = User::where('sv', 0)->count();

        // user Browsing, Country, Operating Log
        $userLoginData = UserLogin::where('created_at', '>=', \Carbon\Carbon::now()->subDay(30))->get(['browser', 'os', 'country']);

        $chart['user_browser_counter'] = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_os_counter'] = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter'] = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);

        $payment['total_deposit_amount']   = Deposit::where('status', 1)->sum('amount');
        $payment['total_deposit_charge']   = Deposit::where('status', 1)->sum('charge');
        $payment['total_deposit_pending']  = Deposit::where('status', 2)->count();
        $payment['total_deposit_rejected'] = Deposit::where('status', 3)->count();

        $paymentWithdraw['total_withdraw_amount']   = Withdrawal::where('status', 1)->sum('amount');
        $paymentWithdraw['total_withdraw_charge']   = Withdrawal::where('status', 1)->sum('charge');
        $paymentWithdraw['total_withdraw_pending']  = Withdrawal::where('status', 2)->count();
        $paymentWithdraw['total_withdraw_rejected'] = Withdrawal::where('status', 3)->count();
        $installerExist                             = file_exists('install');

        $widget['total_subscription']  = Transaction::where('remark', 'purchase_plan')->sum('amount');
        $widget['referral_commission'] = CommissionLog::where('remark', 'referral_commission')->sum('amount');
        $widget['tree_commission']     = CommissionLog::where('remark', 'tree_commission')->sum('amount');
        $widget['free_users']          = User::where('plan_id', 0)->count();

        $widget['pin_generated']     = Recharge::where('created_at', '>=', now()->subDay())->count();
        $widget['used_pin_amount']   = Recharge::used()->sum('amount');
        $widget['unused_pin_amount'] = Recharge::unused()->sum('amount');
        $widget['total_bonus']       = Transaction::whereIn('remark', ['bv_bonus', 'purchased_commission', 'referral_commission', 'tree_commission', 'stockiest_commission'])->sum('amount');
        $widget['total_add_balance'] = Transaction::where('remark', 'balance_add')->sum('amount');
        $widget['total_sub_balance'] = Transaction::where('remark', 'balance_sub')->sum('amount');

        return view('admin.dashboard', compact('pageTitle', 'widget', 'chart', 'payment', 'paymentWithdraw', 'installerExist'));
    }

    public function profile() {
        $pageTitle = 'Profile';
        $admin     = Auth::guard('admin')->user();
        return view('admin.profile', compact('pageTitle', 'admin'));
    }

    public function profileUpdate(Request $request) {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);
        $user = Auth::guard('admin')->user();
        if ($request->hasFile('image')) {
            try {
                $old         = $user->image ?: null;
                $adminImg    = fileManager()->profile()->admin;
                $user->image = fileUploader($request->image, $adminImg->path, $adminImg->size, $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();
        $notify[] = ['success', 'Your profile has been updated.'];
        return redirect()->route('admin.profile')->withNotify($notify);
    }

    public function passwordUpdate(Request $request) {
        $request->validate([
            'old_password' => 'required',
            'password'     => 'required|min:5|confirmed',
        ]);

        $user = Auth::guard('admin')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password do not match !!'];
            return back()->withNotify($notify);
        }
        $user->password = bcrypt($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully.'];
        return back()->withNotify($notify);
    }

    public function notifications() {
        $notifications = AdminNotification::orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        $pageTitle     = 'Notifications';
        return view('admin.notifications', compact('pageTitle', 'notifications'));
    }

    public function notificationRead($id) {
        $notification              = AdminNotification::findOrFail($id);
        $notification->read_status = 1;
        $notification->save();
        if ($notification->click_url == '#') {
            return back();
        }
        return redirect($notification->click_url);
    }

    public function systemInfo() {
        $laravelVersion = app()->version();
        $serverDetails  = $_SERVER;
        $currentPHP     = phpversion();
        $timeZone       = config('app.timezone');
        $pageTitle      = 'System Information';
        return view('admin.info', compact('pageTitle', 'currentPHP', 'laravelVersion', 'serverDetails', 'timeZone'));
    }

    public function readAll() {
        AdminNotification::where('read_status', 0)->update([
            'read_status' => 1,
        ]);
        $notify[] = ['success', 'Notifications read successfully'];
        return back()->withNotify($notify);
    }

}
