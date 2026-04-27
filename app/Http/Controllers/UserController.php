<?php

namespace App\Http\Controllers;

use App\Lib\Mlm;
use App\Models\Plan;
use App\Models\User;
use App\Models\BvLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Recharge;
use App\Models\UserExtra;
use App\Models\Withdrawal;
use App\Lib\BoardStructure;
use App\Models\Transaction;
use App\Models\TransferPin;
use Illuminate\Http\Request;
use App\Models\CommissionLog;
use App\Models\GeneralSetting;
use App\Models\WithdrawMethod;
use App\Rules\FileTypeValidate;
use App\Lib\GoogleAuthenticator;
use App\Models\AdminNotification;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use Illuminate\Support\Facades\DB;
use App\Services\CommissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\UserRegisterService;
use Illuminate\Validation\Rules\Password;
use App\Services\DynamicCompressionService;
use App\Services\AutomaticUserPlacementService;

class UserController extends Controller
{
    public function __construct(
        private CommissionService $commissionService
    )
    {
        $this->activeTemplate = activeTemplate();
    }

    public function home()
    {
        $pageTitle          = 'Dashboard';
        $user               = auth()->user();
        $deposits           = $user->deposits()->where('status', 1)->sum('amount');
        $withdrawals        = $user->withdrawals()->where('status', 1)->sum('amount');
        $referralCommission = $user->commissions->where('remark', 'referral_commission')->sum('amount');
        $treeCommission     = $user->commissions->where('remark', 'tree_commission')->sum('amount');
        $getMaxStage = DynamicCompression::where('username', $user->username)->max('dynamic_compr_settings_id');
        $stage = DynamicComprSetting::find($getMaxStage);
        $stageDownlineCount = DynamicCompression::getDownlinesByLevelAndStage($user->username, $stage->id, $stage->matrix, true);
        // return  $forToday = Transaction::where(['user_id' => $user->id, 'type' => 'binary'])
        // ->where('created_at', 'like', date("Y-m-d") . "%")
        // ->count();
        $commission = CommissionLog::where('user_id', $user->id)->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))
            ->selectRaw('sum(amount) as totalAmount')
            ->selectRaw('DATE(created_at) day')
            ->groupBy('day')->get();

        $commissions['per_day']        = collect([]);
        $commissions['per_day_amount'] = collect([]);
        $commission->map(function ($commissionItem) use ($commissions) {
            $commissions['per_day']->push(date('d', strtotime($commissionItem->day)));
            $commissions['per_day_amount']->push($commissionItem->totalAmount + 0);
        });
        return view($this->activeTemplate . 'user.dashboard', compact('pageTitle', 'user', 'deposits', 'withdrawals', 'referralCommission', 'treeCommission', 'commissions', 'stage', 'stageDownlineCount'));
    }

    public function profile()
    {
        $pageTitle = "Profile Setting";
        $user      = Auth::user();
        return view($this->activeTemplate . 'user.profile_setting', compact('pageTitle', 'user'));
    }

    public function submitProfile(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname'  => 'required|string|max:50',
            'address'   => 'nullable|string|max:80',
            'state'     => 'nullable|string|max:80',
            'zip'       => 'nullable|string|max:40',
            'city'      => 'nullable|string|max:50',
            'image'     => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ], [
            'firstname.required' => 'First name field is required',
            'lastname.required'  => 'Last name field is required',
        ]);

        $user = Auth::user();
        $user = User::find($user->id);

        $user->firstname         = $request->firstname;
        $user->lastname          = $request->lastname;
        $user->telegram_username = $request->telegram_username;

        $user->address = [
            'address' => $request->address,
            'state'   => $request->state,
            'zip'     => $request->zip,
            'country' => @$user->address->country,
            'city'    => $request->city,
        ];

        if ($request->hasFile('image')) {
            $location    = fileManager()->profile()->user->path;
            $size        = fileManager()->profile()->user->size;
            $filename    = fileUploader($request->image, $location, $size, $user->image);
            $user->image = $filename;
        }
        $user->save();
        $notify[] = ['success', 'Profile updated successfully'];
        return back()->withNotify($notify);
    }

    public function changePassword()
    {
        $pageTitle = 'Change password';
        return view($this->activeTemplate . 'user.password', compact('pageTitle'));
    }

    public function submitPassword(Request $request)
    {

        $password_validation = Password::min(6);
        $general             = GeneralSetting::first();
        if ($general->secure_password) {
            $password_validation = $password_validation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', $password_validation],
        ]);

        try {
            $user = auth()->user();
            if (Hash::check($request->current_password, $user->password)) {
                $password       = Hash::make($request->password);
                $user->password = $password;
                $user->save();
                $notify[] = ['success', 'Password changed successfully'];
                return back()->withNotify($notify);
            } else {
                $notify[] = ['error', 'The password doesn\'t match!'];
                return back()->withNotify($notify);
            }
        } catch (\PDOException $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    /*
     * Deposit History
     */
    public function depositHistory()
    {
        $pageTitle    = 'My Deposits';
        $emptyMessage = 'No deposit found';
        $logs         = auth()->user()->deposits()->with(['gateway'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.deposit_history', compact('pageTitle', 'emptyMessage', 'logs'));
    }

    /*
     * Withdraw Operation
     */

    public function withdrawMoney()
    {
        $withdrawMethod = WithdrawMethod::where('status', 1)->get();
        $pageTitle      = 'Withdraw Money';
        return view($this->activeTemplate . 'user.withdraw.methods', compact('pageTitle', 'withdrawMethod'));
    }

    public function withdrawStore(Request $request)
    {
        $request->validate([
            'method_code'  => 'required',
            'amount'      => 'required|numeric',
            // 'recharge_pin' => 'required|string',
        ]);
        $method = WithdrawMethod::where('id', $request->method_code)->where('status', 1)->firstOrFail();
        $user   = auth()->user();

        // $rechargePin = Recharge::unused()->where('pin_no', $request->recharge_pin)->first();
        // if (!$rechargePin) {
        //     $notify[] = ['error', 'Recharge pin already used '];
        //     return back()->withNotify($notify);
        // }

        $amount = $request->amount;

        if ($amount < $method->min_limit) {
            $notify[] = ['error', 'Your requested amount is smaller than minimum amount'];
            return back()->withNotify($notify);
        }
        if ($amount > $method->max_limit) {
            $notify[] = ['error', 'Your requested amount is larger than maximum amount'];
            return back()->withNotify($notify);
        }

        // if ($request->amount > $user->balance) {
        if ($amount > $user->commission_wallet) {
            $notify[] = ['error', 'You do not have sufficient commission balance for withdraw'];
            return back()->withNotify($notify);
        }

        $charge      = $method->fixed_charge + ($amount * $method->percent_charge / 100);
        $afterCharge = $amount - $charge;
        $finalAmount = $afterCharge * $method->rate;

        $withdraw               = new Withdrawal();
        $withdraw->method_id    = $method->id; // wallet method ID
        $withdraw->user_id      = $user->id;
        // $withdraw->pin_id       = $rechargePin->id;
        $withdraw->amount       = $amount;
        $withdraw->currency     = $method->currency;
        $withdraw->rate         = $method->rate;
        $withdraw->charge       = $charge;
        $withdraw->final_amount = $finalAmount;
        $withdraw->after_charge = $afterCharge;
        $withdraw->trx          = getTrx();
        $withdraw->save();
        session()->put('wtrx', $withdraw->trx);
        return redirect()->route('user.withdraw.preview');
    }

    public function withdrawPreview()
    {
        $withdraw  = Withdrawal::with('method', 'user')->where('trx', session()->get('wtrx'))->where('status', 0)->orderBy('id', 'desc')->firstOrFail();
        $pageTitle = 'Withdraw Preview';
        return view($this->activeTemplate . 'user.withdraw.preview', compact('pageTitle', 'withdraw'));
    }

    public function withdrawSubmit(Request $request)
    {
        $general  = GeneralSetting::first();
        $withdraw = Withdrawal::with('method', 'user', 'reachargePin')->where('trx', session()->get('wtrx'))->where('status', 0)->orderBy('id', 'desc')->firstOrFail();

        $rules      = [];
        $inputField = [];
        if ($withdraw->method->user_data != null) {
            foreach ($withdraw->method->user_data as $key => $cus) {
                $rules[$key] = [$cus->validation];
                if ($cus->type == 'file') {
                    array_push($rules[$key], 'image');
                    array_push($rules[$key], new FileTypeValidate(['jpg', 'jpeg', 'png']));
                    array_push($rules[$key], 'max:2048');
                }
                if ($cus->type == 'text') {
                    array_push($rules[$key], 'max:191');
                }
                if ($cus->type == 'textarea') {
                    array_push($rules[$key], 'max:300');
                }
                $inputField[] = $key;
            }
        }

        $request->validate($rules);

        $user = auth()->user();
        if ($user->ts) {
            $response = verifyG2fa($user, $request->authenticator_code);
            if (!$response) {
                $notify[] = ['error', 'Invalid verification code provided'];
                return back()->withNotify($notify);
            }
        }

        // if ($withdraw->amount > $user->balance) {
        if ($withdraw->amount > $user->commission_wallet) {
            $notify[] = ['error', 'Your requested amount is larger then your current balance'];
            return back()->withNotify($notify);
        }

        $directory  = date("Y") . "/" . date("m") . "/" . date("d");
        $path       = fileManager()->verify()->withdraw->path . '/' . $directory;
        $collection = collect($request);
        $reqField   = [];
        if ($withdraw->method->user_data != null) {
            foreach ($collection as $k => $v) {
                foreach ($withdraw->method->user_data as $inKey => $inVal) {
                    if ($k != $inKey) {
                        continue;
                    } else {
                        if ($inVal->type == 'file') {
                            if ($request->hasFile($inKey)) {
                                try {
                                    $reqField[$inKey] = [
                                        'field_name' => $directory . '/' . fileUploader($request[$inKey], $path),
                                        'type'       => $inVal->type,
                                    ];
                                } catch (\Exception $exp) {
                                    $notify[] = ['error', $request[$inKey] . ' file couldn\'t upload'];
                                    return back()->withNotify($notify)->withInput();
                                }
                            }
                        } else {
                            $reqField[$inKey] = $v;
                            $reqField[$inKey] = [
                                'field_name' => $v,
                                'type'       => $inVal->type,
                            ];
                        }
                    }
                }
            }
            $withdraw['withdraw_information'] = $reqField;
        } else {
            $withdraw['withdraw_information'] = null;
        }

        $withdraw->status = 2;
        $withdraw->save();

        // $recharge         = $withdraw->reachargePin;
        // $recharge->status = 1;
        // $recharge->save();

        // $user->balance -= $withdraw->amount;
        $user->commission_wallet -= $withdraw->amount;
        $user->save();

        $transaction          = new Transaction();
        $transaction->user_id = $withdraw->user_id;
        $transaction->amount  = $withdraw->amount;
        // $transaction->post_balance = $user->balance;
        $transaction->post_balance = $user->commission_wallet;
        $transaction->charge       = $withdraw->charge;
        $transaction->trx_type     = '-';
        $transaction->details      = $transaction->details      = showAmount($withdraw->final_amount) . ' ' . $withdraw->currency . ' withdrawn via ' . $withdraw->method->name;
        $transaction->trx          = $withdraw->trx;
        $transaction->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $user->id;
        $adminNotification->title     = 'New withdrawal request from ' . $user->username;
        $adminNotification->click_url = urlPath('admin.withdraw.details', $withdraw->id);
        $adminNotification->save();

        notify($user, 'WITHDRAW_REQUEST', [
            'method_name'     => $withdraw->method->name,
            'method_currency' => $withdraw->currency,
            'method_amount'   => showAmount($withdraw->final_amount),
            'amount'          => showAmount($withdraw->amount),
            'charge'          => showAmount($withdraw->charge),
            'currency'        => $general->cur_text,
            'rate'            => showAmount($withdraw->rate),
            'trx'             => $withdraw->trx,
            'post_balance'    => showAmount($user->commission_wallet),
        ]);

        $notify[] = ['success', 'Withdrawal request sent successfully'];
        return redirect()->route('user.withdraw.history')->withNotify($notify);
    }

    public function product()
    {
        $pageTitle    = "Stock Product";
        $emptyMessage = "No Products found";
        $products     = Product::where('status', 1)->paginate(getPaginate());
        return view($this->activeTemplate . 'user.product', compact('pageTitle', 'products', 'emptyMessage'));
    }

    public function productDetails($id)
    {
        $emptyMessage = "No Products found";
        $product      = Product::findOrFail($id);
        $pageTitle    = $product->name;
        $stockiest    = User::active()->where('stockiest', 1)->where('id', '!=', auth()->id())->get();

        $plan = Plan::where('id', Auth::user()->plan_id)->first();

        return view($this->activeTemplate . 'user.product_details', compact('pageTitle', 'product', 'emptyMessage', 'stockiest', 'plan'));
    }

    public function withdrawLog()
    {
        $pageTitle    = "My Withdrawals";
        $emptyMessage = "No withdrawals found";
        $withdraws    = Withdrawal::where('user_id', Auth::id())->where('status', '!=', 0)->with('method')->orderBy('id', 'desc')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.withdraw.log', compact('pageTitle', 'withdraws', 'emptyMessage'));
    }

    public function orderDetails()
    {
        $pageTitle    = "My Oder History";
        $emptyMessage = "No orders found";
        $orders       = Order::where('user_id', auth()->id())->latest('id')->with('product', 'soldby')->paginate(getPaginate());
        return view($this->activeTemplate . 'user.order_details', compact('pageTitle', 'orders', 'emptyMessage'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'stockiest_id' => 'required|integer|exists:users,id',
            'product_id'   => 'required|integer|gt:0|exists:products,id',
            'quantity'     => 'required|integer|gt:0',
        ], [
            "stockiest_id.integer" => 'Please select valid stockiest',
            "product_id.integer"   => 'Please select valid product',
            "quantity.integer"     => "Please select valid quantity",

        ]);

        $stockiest = User::active()->findOrFail($request->stockiest_id);

        if (!$stockiest->stockiest) {
            $notify[] = ['error', 'Stockiest is not valid'];
            return back()->withNotify($notify);
        }

        $user        = auth()->user();
        $quantity    = $request->quantity;
        $product     = Product::findOrFail($request->product_id);
        $price       = $product->price;
        $totalAmount = $price * $quantity;
        $general     = GeneralSetting::first();
        $trx         = getTrx();

        if ($request->stockiest_id == $user->id) {
            $notify[] = ['error', 'You can\'t buy your product form you'];
            return back()->withNotify($notify);
        }
        if ($totalAmount > $user->balance) {
            $notify[] = ['error', 'You have not enough balance .Please deposit first'];
            return redirect()->route('user.deposit');
        }
        $user->balance -= $totalAmount;
        $user->save();

        $order               = new Order();
        $order->stockiest_id = $request->stockiest_id;
        $order->product_id   = $request->product_id;
        $order->quantity     = $quantity;
        $order->amount       = $price;
        $order->total_amount = $price * $quantity;
        $order->order_date   = now();
        $order->user_id      = auth()->id();
        $order->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $totalAmount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '-';
        $transaction->details      = showAmount($totalAmount) . ' ' . $general->cur_text . ' deducted  for order';
        $transaction->trx          = $trx;
        $transaction->save();

        notify($user, 'ORDER_PALACED', [
            'trx'           => $trx,
            'quantity'      => $quantity,
            'product_name'  => $product->name,
            'product_price' => $price,
            'details'       => showAmount($totalAmount) . ' ' . $general->cur_text . ' deducted  for order',
        ]);
        $notify[] = ['success', 'You have successfully purchase'];
        return redirect()->route('user.order.details')->withNotify($notify);
    }

    public function claimProduct(Request $request)
    {
        $request->validate([
            'claim_product_stockiest_id' => 'required|integer|exists:users,id',
            'product_id'                 => 'required|integer|gt:0|exists:products,id',
            'claim_product_quantity'     => 'required|integer|gt:0',
        ], [
            "claim_product_stockiest_id.integer" => 'Please select valid stockiest',
            "product_id.integer"                 => 'Please select valid product',
            "claim_product_quantity.integer"     => "Please select valid quantity",

        ]);

        $request->quantity     = $request->claim_product_quantity;
        $request->stockiest_id = $request->claim_product_stockiest_id;

        $stockiest = User::active()->find($request->stockiest_id);

        if (!$stockiest->stockiest) {
            $notify[] = ['error', 'Stockiest is not valid'];
            return back()->withNotify($notify);
        }

        $user        = auth()->user();
        $quantity    = $request->quantity;
        $product     = Product::findOrFail($request->product_id);
        $price       = $product->price;
        $totalAmount = $price * $quantity;
        $general     = GeneralSetting::first();
        $trx         = getTrx();

        if ($request->stockiest_id == $user->id) {
            $notify[] = ['error', 'You can\'t buy your product form you'];
            return back()->withNotify($notify);
        }

        if ($totalAmount > $user->rem_plan_price) {
            $notify[] = ['error', 'You don\'t have enough balance in your plan remaining price.'];
            return back()->withNotify($notify);
        }

        $user->rem_plan_price -= $totalAmount;
        $user->save();

        $order                   = new Order();
        $order->stockiest_id     = $request->stockiest_id;
        $order->product_id       = $request->product_id;
        $order->quantity         = $quantity;
        $order->amount           = $price;
        $order->total_amount     = $price * $quantity;
        $order->order_date       = now();
        $order->user_id          = auth()->id();
        $order->order_using_plan = 1;
        $order->save();

        notify($user, 'ORDER_PALACED', [
            'trx'           => $trx,
            'quantity'      => $quantity,
            'product_name'  => $product->name,
            'product_price' => $price,
            'details'       => showAmount($totalAmount) . ' ' . $general->cur_text . ' deducted  for order',
        ]);

        $notify[] = ['success', 'You have successfully purchase'];
        return redirect()->route('user.order.details')->withNotify($notify);
    }

    public function orderManage()
    {
        $pageTitle    = "Manage Order";
        $emptyMessage = "No Order Found";
        $orders       = Order::where('stockiest_id', auth()->id())->latest('id')->with(['product', 'soldby', 'orderby'])->paginate(getPaginate());
        return view($this->activeTemplate . 'user.orders', compact('pageTitle', 'orders', 'emptyMessage'));
    }

    public function rejected($id)
    {
        $order  = Order::where('status', 0)->findOrFail($id);
        $amount = $order->total_amount;

        $user = $order->orderby;
        $user->balance += $amount;
        $user->save();

        $order->status = 9;
        $order->save();

        $notify[] = ['success', 'Order rejected successfully'];
        return back()->withNotify($notify);
    }

    public function approved($id)
    {
        $order   = Order::with(['soldby', 'orderby', 'product'])->findOrFail($id);
        $soldBy  = @$order->soldby;
        $trx     = getTrx();
        $general = GeneralSetting::first();

        if (!@$soldBy->plan_id) {
            $notify[] = ['error', 'Something wrong,Please try again'];
            return back()->withNotify($notify);
        }
        DB::beginTransaction();
        try {
            // UserExtra::payMatchingBonus(100);
            // $plan                = @$soldBy->plan;
            $stockiestCommission = $order->product->stockiest_commission;
            $commission          = $this->getCommission($order->total_amount, $stockiestCommission);
            $order->status       = 1;
            $order->save();

            // Check for binary matching
            // $soldBy->balance += $commission;
            $soldBy->commission_wallet += $commission;
            $soldBy->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $soldBy->id;
            $transaction->amount       = $commission;
            $transaction->post_balance = $soldBy->commission_wallet;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->remark       = 'stockiest_commission';
            $transaction->details      = 'Stockiest commission';
            $transaction->trx          = $trx;
            $transaction->save();

            $user = $order->orderBy;
            if (!$order->order_using_plan) {
                $this->purchasedCommission($user, $order->total_amount, $trx);
            }
            $bv = ($order->quantity * $order->product->bv);
            $userBv = UserExtra::where('user_id', $user->id)->first();
            if ($userBv) {
                $userBv->order_bv += $bv;
                $userBv->save();
            } else {
                UserExtra::create([
                    'user_id' => $user->id,
                    'order_bv' => $bv
                ]);
            }
            // reward uplines with product bv
            // return$this->bvUpdateLog($user, $bv);
            UserExtra::updateBinaryTeamBVPurchase($user, $bv, $user, 10);
            notify($soldBy, 'STOCKIEST_COMMISSION', [
                'price'        => showAmount($commission),
                'currency'     => $general->cur_text,
                'trx'          => $trx,
                'post_balance' => showAmount($soldBy->commission_wallet),
            ]);

            DB::commit();
            $notify[] = ['success', 'Order approved successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
        }
        $notify[] = ['error', 'Something wrong,Please try again'];
        return back()->withNotify($notify);
    }

    private function purchasedCommission($user, $amount, $trx)
    {
        $meUser                = $user;
        $general               = GeneralSetting::first();
        $directBuyerCommission = $this->getCommission($amount, $general->direct_buyer);

        $meUser->commission_wallet += $directBuyerCommission;
        $meUser->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $meUser->id;
        $transaction->amount       = $directBuyerCommission;
        $transaction->post_balance = $meUser->commission_wallet;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->remark       = 'purchased_commission';
        $transaction->details      = 'purchased commission';
        $transaction->trx          = $trx;
        $transaction->save();

        //Puchase commission
        $purchasedCommisson = new CommissionService();
        $purchasedCommisson->purchaseCommission($user, $amount, $general);
    }


    private function bvUpdateLog($purchaseUser, $bv)
    {
        return $bv;
        $user = $purchaseUser;
        while (0 == 0) {
            $upper = User::where('id', $user->ref_id)->where('plan_id', '!=', 0)->first();
            if (!$upper) {
                break;
            }
            return $upper->userExtra;
            $upper->bv_amount = $bv;
            $upper->save();

            $bvlog          = new BvLog();
            $bvlog->user_id = $upper->id;
            $extra          = $upper->userExtra;
            if ($user->position == "left") {
                $extra->bv_left += $bv;
                $bvlog->position = '1';
            }
            if ($user->position == "right") {
                return $bv;
                $extra->bv_right += $bv;
                $bvlog->position = '2';
            }

            $extra->save();
            $bvlog->amount  = $bv;
            $bvlog->details = 'BV from ' . Auth::user()->username;
            $bvlog->save();
            $user = $upper;
        }
    }
    private function getCommission($amount, $commission)
    {
        return $amount * $commission / 100;
    }

    public function manageDetails($id)
    {
        $pageTitle    = "Manage Order";
        $emptyMessage = "No Order Found";
        $order        = Order::with(['orderby', 'product', 'soldby'])->findOrFail($id);
        return view($this->activeTemplate . 'user.order_manage', compact('pageTitle', 'order', 'emptyMessage'));
    }

    public function show2faForm()
    {
        $general   = GeneralSetting::first();
        $ga        = new GoogleAuthenticator();
        $user      = auth()->user();
        $secret    = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . $general->sitename, $secret);
        $pageTitle = 'Google 2FA Authentication';
        return view($this->activeTemplate . 'user.twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'key'  => 'required',
            'code' => 'required',
        ]);
        $response = verifyG2fa($user, $request->code, $request->key);
        if ($response) {
            $user->tsc = $request->key;
            $user->ts  = 1;
            $user->save();
            $notify[] = ['success', 'Google 2FA verification enabled successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Invalid verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $user     = auth()->user();
        $response = verifyG2fa($user, $request->code);
        if ($response) {
            $user->tsc = null;
            $user->ts  = 0;
            $user->save();
            $notify[] = ['success', 'Google 2FA verification disabled successfully'];
        } else {
            $notify[] = ['error', 'Invalid verification code provided'];
        }
        return back()->withNotify($notify);
    }

    public function plans()
    {
        $pageTitle = 'Plan Upgrade';
        $plans     = Plan::where('status', 1)->get();
        return view($this->activeTemplate . 'user.plans', compact('pageTitle', 'plans'));
    }

    public function planStore(Request $request)
    {
        $this->validate($request, [
            'plan_id' => 'required|integer',
        ]);
        $plan = Plan::find($request->plan_id);
        if (!$plan) {
            $notify[] = ['error', 'Invalid Plan'];
            return back()->withNotify($notify);
        }
        $user = auth()->user();
        if ($user->plan_id >= $plan->id) {
            $notify[] = ['error', 'You can only upgrade to a higher plan'];
            return back()->withNotify($notify);
        }
        /* if ($user->balance < $plan->price) {
            $notify[] = ['error', 'Insufficient Balance'];
            return back()->withNotify($notify);
        } */

        $oldPlan = Plan::where('id',$user->plan_id)->first();
        if (!$oldPlan) {
            $notify[] = ['error', 'Something went wrong, we could not verify existing plan.'];
            return back()->withNotify($notify);
        }

        $upgradePrice = $plan->price - $oldPlan->price;
        $upgradePV = $plan->pv - $oldPlan->pv;
        $upgradeBV = $plan->bv - $oldPlan->bv;

        if ($user->balance < $upgradePrice) {
            $notify[] = ['error', 'Insufficient Balance'];
            return back()->withNotify($notify);
        }

        $oldPlanID = $user->plan_id;
        $user->balance -= $upgradePrice;
        $user->rem_plan_price += $upgradePrice; // Fix product claiming issues
        $user->plan_id = $plan->id;
        $user->save();

        $trx = getTrx();

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $plan->price;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '-';
        $transaction->remark       = 'purchase_plan';
        $transaction->details      = 'Upgraded to ' . $plan->name . ' plan';
        $transaction->trx          = $trx;
        $transaction->save();

        $general = GeneralSetting::first();

        $userService = new UserRegisterService();
        $userService->userRegistrationHelper($user, $plan, $general, $upgradePrice, $upgradePV, $upgradeBV);

        notify($user, 'PLAN_PURCHASED', [
            'price'        => showAmount($plan->amount),
            'currency'     => $general->cur_text,
            'name'         => $plan->name,

            'post_balance' => showAmount($user->balance),
        ]);

        /* ?$mlm = new Mlm($user, $plan, $trx);
        if ($oldPlanID == 0) {
            $mlm->updatePaidCount();
        }
        
        if ($plan->bv) {
            $mlm->updateBV($user, $plan->pv);
        }
        
        $mlm->referralCommission();
        
        // $mlm->boardCommission();
        
        if ($plan->tree_commission > 0) {
           $mlm->treeCommission();
        } */

        $notify[] = ['success', 'Plan subscribed successfully'];
        return back()->withNotify($notify);
    }



    public function binaryTree($user = null)
    {
        $pageTitle   = 'Binary Tree';
        $info        = json_decode(json_encode(getIpInfo()), true);
        $mobile_code = @implode(',', $info['code']);
        $countries   = getCountryList();
        $stockiests  = User::where('status', 1)->where('stockiest', 1)->get();
        $mlm         = new Mlm;
        $user        = $user ? User::where('username', $user)->first() : null;
        if ($user) {
            $tree = $mlm->showTreePage($user);
        } else {
            $tree = $mlm->showTreePage(Auth::user());
        }

        $plans = Plan::where('status', 1)->get();
        return view($this->activeTemplate . 'user.tree', compact('pageTitle', 'plans', 'tree', 'mobile_code', 'countries', 'stockiests'));
    }

    public function testBinaryTree($user = null)
    {
        $pageTitle   = 'Binary Tree';
        $info        = json_decode(json_encode(getIpInfo()), true);
        $mobile_code = @implode(',', $info['code']);
        $countries   = getCountryList();
        $stockiests  = User::where('status', 1)->where('stockiest', 1)->get();
        $mlm         = new Mlm;
        $user        = $user ? User::where('username', $user)->first() : null;


        $user = auth()->user();
        return $value = $user->userExtra;

        if ($user) {
            $tree = $mlm->showTestTreePage($user);
        } else {
            $tree = $mlm->showTestTreePage(Auth::user());
        }

        $plans = Plan::where('status', 1)->get();
        return view($this->activeTemplate . 'user.test_tree', compact('pageTitle', 'plans', 'tree', 'mobile_code', 'countries', 'stockiests'));
    }

    public function createUser(Request $request)
    {
        $password_validation = Password::min(6);
        $countryData         = getCountryList();
        $countryArray        = (array) $countryData;
        $countries           = implode(',', array_keys($countryArray));
        $general             = GeneralSetting::first();
        $agree               = 'nullable';
        if ($general->agree) {
            $agree = 'required';
        }
        $request->validate([
            'referral'  => 'required|exists:users,username',
            'position'  => 'required|string|max:40|in:left,right',
            'firstname' => 'sometimes|required',
            'lastname'  => 'sometimes|required',
            'email'     => 'required|string|email',
            'mobile'    => 'required',
            'password'  => ['required', 'confirmed', $password_validation],
            'username'  => 'required|alpha_num|unique:users|min:6',
            'country'   => 'required|in:' . $countries,
            'plan_id'   => 'required|exists:plans,id',
            'stockiest' => 'required|exists:users,id',
            'agree'     => $agree,
        ]);
        $general     = GeneralSetting::first();
        $referUser   = User::where('username', $request->refer_by)->first();
        $countryData = getCountryList();
        $countryCode = @$request->country;
        $country     = @$countryData->$countryCode->country;
        $dialCode    = @$countryData->$countryCode->dial_code;

        $referUser = User::where('username', $request->referral)->first(); // $me = auth()->user();
        if (!$referUser) {
            $notify[] = ['error', 'Referrer user not found'];
            return back()->withNotify($notify)->withInput();
        }

        $board = DynamicComprSetting::first();

        $plan = Plan::where('id', $request->plan_id)->where('status', 1)->first();
        if (!$plan) {
            $notify[] = ['error', 'Invalid Plan'];
            return back()->withNotify($notify);
        }

        if ($referUser->balance < $plan->price) {
            $notify[] = ['error', 'Insufficient balance to initial purchase plan'];
            return back()->withNotify($notify)->withInput();
        }

        try {            
            DB::transaction(function() use($request, $board, $referUser, $plan,$general,$countryCode,$dialCode,$country) {
                $lastID = User::latest()->first();
    
                $user = User::create([
                    'referral' => $request->referral,
                    'username' => str_replace(' ', '', $request->username),
                    'email' => strtolower(trim($request->email)),
                    'password' => Hash::make($request->password),
                    'firstname'    => $request->firstname,
                    'lastname'     => $request->lastname,
                    'board_id'     => $board->id,
                    'ref_id'       => $referUser->id,
                    'plan_id'           => $plan->id,
                    'plan_price'       => $plan->price,
                    'rem_plan_price'   => $plan->price,
                    'stockiest_user_id' => $request->stockiest,
                    'unique_id'        => $general->user_prefix . $lastID->id,
                    'country_code' => $countryCode,
                    'mobile'       => $dialCode . $request->mobile,
                    'status' => 1,
                    'ev'     => 1,
                    'sv'     => 1,
                    'ts'     => 0,
                    'tv'     => 1,
                ]);
     
                $user->address = [
                    'address' => '',
                    'state'   => '',
                    'zip'     => '',
                    'country' => $country,
                    'city'    => '',
                ];
                
                AutomaticUserPlacementService::updateUserPlacement($request->placement, $user->username, $request->position);
                $user = User::find($user->id); // Get the updated user row
    
                //Debit the user for the plan price
                $referUser->balance -= $plan->price;
                $referUser->save(); //paid to plan price
    
                $transaction = new Transaction();
                $transaction->trx_type = '-';
                $transaction->user_id = $referUser->id;
                $transaction->amount = $plan->price;
                $transaction->post_balance = $referUser->balance ?? 0;
                $transaction->charge = 0;
                $transaction->trx = getTrx();
                $transaction->details = "purchase_plan";
                $transaction->details = "Plan Purchase for " . $user->username;
                $transaction->save();
    
                $userService = new UserRegisterService();
                $userService->userRegistrationHelper($user,$plan,$general);
    
                notify($user, 'PLAN_PURCHASED', [
                    'price'        => showAmount($plan->price),
                    'currency'     => $general->cur_text,
                    'name'         => $plan->name,
                    'post_balance' => showAmount($user->balance),
                ]);
    
                $adminNotification = new AdminNotification();
                $adminNotification->user_id = $user->id;
                $adminNotification->title = 'New member registered';
                $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
                $adminNotification->save();
            });
            
        }
        catch (\Exception $e) {
            return $e;
        }

        $notify[] = ['success', 'User added successfully'];

        return redirect()->route('user.binary.tree')->withNotify($notify);       
    }
    
    public function transactions()
    {
        $pageTitle    = 'Transactions';
        $transactions = Transaction::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'Transactions not found';

        return view($this->activeTemplate . 'user.transactions', compact('pageTitle', 'transactions', 'emptyMessage'));
    }

    public function bvLogs()
    {
        $pageTitle    = 'BV Logs';
        $logs         = BvLog::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'BV Logs not found';
        return view($this->activeTemplate . 'user.bv_logs', compact('pageTitle', 'logs', 'emptyMessage'));
    }

    public function referrals()
    {
        $pageTitle    = 'Referrals';
        $referrals    = User::where('ref_id', auth()->id())->paginate(getPaginate());
        $emptyMessage = 'Referrals not found';
        return view($this->activeTemplate . 'user.referrals', compact('pageTitle', 'referrals', 'emptyMessage'));
    }

    public function referralCommission()
    {
        $pageTitle    = 'Referral Commission';
        $transactions = CommissionLog::where('user_id', Auth::user()->id)->where('remark', 'referral_commission')->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'Commission not found';
        return view($this->activeTemplate . 'user.transactions', compact('pageTitle', 'transactions', 'emptyMessage'));
    }

    public function binaryCommission()
    {
        $pageTitle    = 'Tree Commission';
        $transactions = CommissionLog::where('user_id', Auth::user()->id)->where('remark', 'tree_commission')->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'Tree not found';
        return view($this->activeTemplate . 'user.transactions', compact('pageTitle', 'transactions', 'emptyMessage'));
    }

    public function binarySummery()
    {
        $pageTitle = 'Binary Summery';
        $user      = auth()->user();
        $logs      = UserExtra::where('user_id', $user->id)->firstOrfail();
        return view($this->activeTemplate . 'user.binary_summery', compact('pageTitle', 'user', 'logs'));
    }

    public function transferBalance()
    {
        $pageTitle = 'Transfer Balance';
        return view($this->activeTemplate . 'user.transfer_balance', compact('pageTitle'));
    }

    public function transferConfirm(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'amount'   => 'required|numeric|gt:0',
        ]);
        $user   = auth()->user();
        $toUser = User::where('username', $request->username)->first();
        if (!$toUser) {
            $notify[] = ['error', 'User not found'];
            return back()->withNotify($notify);
        }
        if ($user->id == $toUser->id) {
            $notify[] = ['error', 'You cann\'t send money to your own account'];
            return back()->withNotify($notify);
        }
        $general    = GeneralSetting::first();
        $amount     = $request->amount;
        $fixed      = $general->bal_trans_fixed_charge;
        $percent    = $general->bal_trans_per_charge;
        $charge     = ($amount * $percent / 100) + $fixed;
        $withCharge = $amount + $charge;
        if ($user->balance < $withCharge) {
            $notify[] = ['error', 'You have no sufficient balance'];
            return back()->withNotify($notify);
        }
        $user->balance -= $withCharge;
        $user->save();

        $trx                       = getTrx();
        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $withCharge;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = $charge;
        $transaction->trx_type     = '-';
        $transaction->details      = 'Balance transfer to ' . $toUser->username;
        $transaction->trx          = $trx;
        $transaction->save();

        $toUser->balance += $amount;
        $toUser->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $toUser->id;
        $transaction->amount       = $amount;
        $transaction->post_balance = $toUser->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = 'Balance receive from ' . $user->username;
        $transaction->trx          = $trx;
        $transaction->save();

        notify($toUser, 'PLAN_PURCHASED', [
            'amount'       => showAmount($amount),
            'name'         => $user->fullname,
            'currency'     => $general->cur_text,
            'post_balance' => showAmount($toUser->balance),
        ]);

        $notify[] = ['success', 'Balance transferred successfully'];
        return back()->withNotify($notify);
    }

    public function recharge()
    {
        $pageTitle = 'Recharge Amount';
        return view($this->activeTemplate . 'user.recharge', compact('pageTitle'));
    }

    public function rechargePin(Request $request)
    {
        $request->validate([
            'pin_no' => 'required|string|exists:recharges,pin_no',
        ]);

        $user  = auth()->user();
        $pinNo = $request->pin_no;
        $pin   = Recharge::where('pin_no', $pinNo)->first();

        if ($pin->status) {
            $notify[] = ['error', 'This pin already used'];
            return back()->withNotify($notify);
        }

        $pin->status    = 1;
        $pin->used_by   = $user->id;
        $pin->used_date = now();
        $pin->save();

        $user->balance += $pin->amount;
        $user->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $pin->amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = 'Pin Recharge';
        $transaction->trx          = getTrx();
        $transaction->save();

        $general = GeneralSetting::first();

        notify($user, 'PIN_RECHARGE', [
            'amount'       => showAmount($pin->amount),
            'pin_code'     => $pinNo,
            'currency'     => $general->cur_text,
            'post_balance' => showAmount($user->balance),
        ]);

        $notify[] = ['success', 'Balance transferred successfully'];
        return back()->withNotify($notify);
    }

    public function usedPin()
    {
        $pageTitle    = "Used Pin";
        $emptyMessage = 'No pin recharge yet';
        $recharges    = Recharge::where('used_by', auth()->id())->paginate(getPaginate());
        return view($this->activeTemplate . 'user.recharge_log', compact('pageTitle', 'recharges', 'emptyMessage'));
    }

    public function boardStracture()
    {
        $pageTitle     = 'Board Structure';
        $user          = auth()->user();
        $boardStucture = new BoardStructure();

        $tree   = $boardStucture->showTreePage($user);
        $boards = DynamicComprSetting::get();

        return view($this->activeTemplate . 'user.board_stracture', compact('pageTitle', 'boardStucture', 'tree', 'boards'));
    }

    public function transferPin()
    {
        $pageTitle = 'Transfer Recharge PIN';
        return view($this->activeTemplate . 'user.transfer_pin', compact('pageTitle'));
    }

    public function transferPinConfirm(Request $request)
    {
        $request->validate([
            'username'   => 'required|string',
            'pin_number' => 'required',
        ]);
        $user   = auth()->user();
        $toUser = User::where('username', $request->username)->first();

        if (!$toUser) {
            $notify[] = ['error', 'User not found'];
            return back()->withNotify($notify);
        }

        if ($user->id == $toUser->id) {
            $notify[] = ['error', 'You cann\'t send pin to your own account'];
            return back()->withNotify($notify);
        }

        $recharge = Recharge::unused()->where('pin_no', $request->pin_number)->first();
        if (!$recharge) {
            $notify[] = ['error', 'Recharge pin not found'];
            return back()->withNotify($notify);
        }

        $alreadyTransferred = TransferPin::where('user_id', $user->id)->where('pin_id', $recharge->id)->exists();
        if ($alreadyTransferred) {
            $notify[] = ['error', 'Already transferred this pin'];
            return back()->withNotify($notify);
        }

        $transfer              = new TransferPin();
        $transfer->pin_id      = $recharge->id;
        $transfer->user_id     = $user->id;
        $transfer->receiver_id = $toUser->id;
        $transfer->save();

        $notify[] = ['success', 'Recharge pin transferred successfully'];
        return back()->withNotify($notify);
    }

    public function transferredPin()
    {
        $pageTitle    = 'Transferred Recharge PIN';
        $pins         = TransferPin::where('user_id', auth()->id())->with(['recharge', 'receiver'])->paginate(getPaginate());
        $emptyMessage = 'Recharge pin not found';
        return view($this->activeTemplate . 'user.transferred_pin', compact('pageTitle', 'pins', 'emptyMessage'));
    }
    public function receivedPin()
    {
        $pageTitle    = 'Received Recharge PIN';
        $pins         = TransferPin::where('receiver_id', auth()->id())->with(['recharge', 'sender'])->paginate(getPaginate());
        $emptyMessage = 'Recharge pin not found';
        return view($this->activeTemplate . 'user.received_pin', compact('pageTitle', 'pins', 'emptyMessage'));
    }
}
