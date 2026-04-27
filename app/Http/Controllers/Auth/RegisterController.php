<?php

namespace App\Http\Controllers\Auth;

use App\Lib\Mlm;
use App\Models\Plan;
use App\Models\User;
use App\Models\Board;
use App\Models\Recharge;
use App\Models\UserLogin;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\DB;
use App\Services\CommissionService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\UserRegisterService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Services\AutomaticUserPlacementService;

class RegisterController extends Controller
{
    // use RegistersUsers;

    public function __construct(
        private CommissionService $commissionService
    ) 
    {
        $this->middleware('guest');
        $this->middleware('regStatus')->except('registrationNotAllowed');
        $this->activeTemplate = activeTemplate();
    }

    public function showRegistrationForm()
    {
        $pageTitle   = "Sign Up";
        $info        = json_decode(json_encode(getIpInfo()), true);
        $mobile_code = @implode(',', $info['code']);
        $countries   = getCountryList();
        $joining     = null;
        // $upper = User::where('id', 3686)->first();
        //  return User::updateBinaryTeamPV($upper, 30, $take = 50);
        $position = session('position');

        if ($position) {
            $user = User::where('username', session('reference'))->first();
            if ($position == 'left') {
                $pos = 'left';
            } else {
                $pos = 'right';
            }
            $positioner = Mlm::getPositioner($user, $pos);
            $join_under = $positioner;
            $joining    = "<small class='help-block2'><strong class='text--success'>Your are joining under $join_under->username at $position  </strong></small>";
        }
        $plans      = Plan::where('status', 1)->get();
        $stockiests = User::where('status', 1)->where('stockiest', 1)->get();
        return view($this->activeTemplate . 'user.auth.register', compact('pageTitle', 'mobile_code', 'countries', 'joining', 'plans', 'stockiests'));
    }

    protected function validator(array $data)
    {
        $general = GeneralSetting::first();
        $password_validation = Password::min(6);
        if ($general->secure_password) {
            $password_validation = $password_validation->mixedCase()->numbers()->symbols()->uncompromised();
        }
        $agree = 'nullable';
        if ($general->agree) {
            $agree = 'required';
        }
        $countryData  = getCountryList();
        $countryArray = (array) $countryData;
        $countries    = implode(',', array_keys($countryArray));

        $validationRules = [
            'refer_by'     => 'required',
            'position'     => 'required|in:left,right',
            'firstname'    => 'sometimes|required',
            'lastname'     => 'sometimes|required',
            'email'        => 'required|string|email',
            'mobile'       => 'required',
            'password'     => ['required', 'confirmed', $password_validation],
            'username'     => 'required|alpha_num|unique:users|min:6',
            'country'      => 'required|in:' . $countries,
            'agree'        => $agree,

            'recharge_pin' => 'required|exists:recharges,pin_no',
            'plan_id'      => 'required|exists:plans,id',
            'stockiest'    => 'required',

        ];

        $validate = Validator::make($data, $validationRules);

        return $validate;
    }

    public function register(Request $request)
    {
        $general = GeneralSetting::first();

        $this->validator($request->all())->validate();
        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $referUser = User::where('username', $request->refer_by)->first();
        if (!$referUser) {
            $notify[] = ['error', 'Referrer user not found'];
            return back()->withNotify($notify)->withInput();
        }

        $rechargePIN = Recharge::where('pin_no', $request->recharge_pin)->where('status', 0)->first();
        if (!$rechargePIN) {
            $notify[] = ['error', 'Recharge PIN is invalid'];
            return back()->withNotify($notify)->withInput();
        }

        $plan = Plan::where('id', $request->plan_id)->first();
        if ($rechargePIN->amount < $plan->price) {
            $notify[] = ['error', 'Insuffient PIN amount to purchase plan'];
            return back()->withNotify($notify)->withInput();
        }
        
        try {
            DB::transaction(function() use($request, $general, $plan) {
                $user = $this->createUser($request, $general);
                event(new Registered($user));

                Auth::login($user);

                // $newUser = $this->registered($user, $plan, $general) ?: redirect($this->redirectPath());
                $userService = new UserRegisterService();
                $userService->userRegistrationHelper($user, $plan, $general);
            });

            return redirect()->route('user.home');
        } 
        catch (\Exception $e) {
            return $e;
        }
    }

    protected function createUser($data, $general)
    {
        $referUser   = User::where('username', $data->refer_by)->first();
        $countryData = getCountryList();
        $countryCode = @$data->country;
        $country     = @$countryData->$countryCode->country;
        $dialCode    = @$countryData->$countryCode->dial_code;

        $board = Board::where('status', 1)->first();

        $plan = Plan::where('id', $data['plan_id'])->where('status', 1)->first();
        $lastID = User::latest()->first();

        $user = User::create([
            'referral' => $referUser->username,
            'username' => str_replace(' ', '', $data->username),
            'email' => strtolower(trim($data->email)),
            'password' => Hash::make($data->password),
            'firstname'    => $data->firstname,
            'lastname'     => $data->lastname,
            'board_id'     => $board->id,
            'ref_id'       => $referUser->id,
            'plan_id'           => $plan->id,
            'plan_price'       => $plan->price,
            'rem_plan_price'   => $plan->price,
            'stockiest_user_id' => $data->stockiest,
            'unique_id'        => $general->user_prefix . $lastID->id,
            'country_code' => $countryCode,
            'mobile'       => $dialCode . $data->mobile,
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

        AutomaticUserPlacementService::addToPlacement($user->referral, $user, $data->position);
        $user = User::find($user->id); // Get the updated user row

        $pin = Recharge::where('pin_no', $data->recharge_pin)->first();
        $pin->used_by   = $user->id;
        $pin->status    = 1;
        $pin->used_date = now();
        $pin->save();

        $trx = getTrx();

        if ($plan->price < $pin->amount) {
            $amount = $pin->amount - $plan->price;
            $user->balance += $amount;
            $user->save();

            $transaction = new Transaction();
            $transaction->trx_type = '+';
            $transaction->user_id = $user->id;
            $transaction->amount       = $amount;
            $transaction->post_balance = $user->balance ?? 0;
            $transaction->charge       = 0;
            $transaction->trx          = $trx;
            $transaction->details      = "Pin Recharge with Purchase";
            $transaction->save();
        }

        $transaction = new Transaction();
        $transaction->trx_type     = '-';
        $transaction->user_id      = $user->id;
        $transaction->amount       = $plan->price;
        $transaction->post_balance = $user->balance ?? 0;
        $transaction->charge       = 0;
        $transaction->trx          = $trx;
        $transaction->details      = "purchase_plan";
        $transaction->details      = "Plan Purchase";
        $transaction->save();

        notify($user, 'PLAN_PURCHASED', [
            'price'        => showAmount($plan->price),
            'currency'     => $general->cur_text,
            'name'         => $plan->name,
            'post_balance' => showAmount($user->balance),
        ]);

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $user->id;
        $adminNotification->title     = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
        $adminNotification->save();

        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();

        if ($exist) {
            $userLogin->longitude    = $exist->longitude;
            $userLogin->latitude     = $exist->latitude;
            $userLogin->city         = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country      = $exist->country;
        } else {
            $info                    = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude    = @implode(',', $info['long']);
            $userLogin->latitude     = @implode(',', $info['lat']);
            $userLogin->city         = @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country      = @implode(',', $info['country']);
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;
        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os      = @$userAgent['os_platform'];
        $userLogin->save();

        return $user;
    }

    public function registered($user, $plan, $general)
    {
        $userService = new UserRegisterService();
        $userService->userRegistrationHelper($user,$plan,$general);

        return redirect()->route('user.home');
    }

    public function checkUser(Request $request)
    {
        // Required
        $validator = Validator::make($request->all(), [
            'value'  => 'required',
            'column' => 'required|in:email,mobile,username',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error']);
        }
        $user = User::where($request->column, $request->value)->first();
        if ($user) {
            return response()->json(['status' => 'exists', 'message' => "This $request->column is already exist"]);
        }
        return response()->json(['status' => 'ok']);
    }


}
