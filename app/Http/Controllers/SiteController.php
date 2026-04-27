<?php

namespace App\Http\Controllers;

use App\Lib\Mlm;
use Carbon\Carbon;
use App\Models\Page;
use App\Models\Plan;
use App\Models\User;
use App\Models\Product;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Recharge;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\GeneralSetting;
use App\Models\SupportMessage;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function index()
    {
        $pageTitle = 'Home';
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'home')->first();

        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }
        $position = @$_GET['position'];
        if ($position) {
            session()->put('position', $position);
        }


        return view($this->activeTemplate . 'home', compact('pageTitle', 'sections'));
    }

    public function pages($slug)
    {
        $page      = Page::where('tempname', $this->activeTemplate)->where('slug', $slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections  = $page->secs;
        return view($this->activeTemplate . 'pages', compact('pageTitle', 'sections'));
    }


    public function contact()
    {
        $pageTitle = "Contact Us";
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'contact')->first();
        return view($this->activeTemplate . 'contact', compact('pageTitle', 'sections'));
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'email' => 'required|max:191',
            'subject' => 'required|max:100',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }


        $random = getNumber();

        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->priority = 2;


        $ticket->ticket = $random;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = 0;
        $ticket->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'A new support ticket created';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $notify[] = ['success', 'Support ticket created successfully'];

        return redirect()->route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return redirect()->back();
    }

    public function products()
    {
        $pageTitle = 'Products';
        $products = Product::latest('id')->paginate(15);
         return view($this->activeTemplate . 'products', compact('products', 'pageTitle'));
    }
    public function productDetails($id)
    {
        $product = Product::find($id);
        if (!$product) {
          return redirect()->back();
        }
        $pageTitle = 'Product Details';
           return view($this->activeTemplate . 'product-details', compact('product', 'pageTitle'));
    }

    public function blogs()
    {
        $pageTitle = 'Blogs';
        $blogs = Frontend::where('data_keys', 'blog.element')->orderBy('id', 'desc')->paginate(15);
        $sections = Page::where('tempname', $this->activeTemplate)->where('slug', 'blog')->first();
        return view($this->activeTemplate . 'blogs', compact('blogs', 'pageTitle', 'blogs', 'sections'));
    }
   
    public function blogDetails($slug, $id)
    {
        $blog = Frontend::where('id', $id)->where('data_keys', 'blog.element')->firstOrFail();
        $pageTitle = 'Blog Details';
        $recentBlogs = Frontend::where('id', '!=', $id)->where('data_keys', 'blog.element')->orderBy('id', 'desc')->limit(6)->get();
        return view($this->activeTemplate . 'blog_details', compact('blog', 'pageTitle', 'recentBlogs'));
    }


    public function cookieAccept()
    {
        $general = GeneralSetting::first();
        Cookie::queue('gdpr_cookie', $general->sitename, 43200);
        return back();
    }

    public function cookiePolicy()
    {
        $pageTitle = 'Cookie Policy';
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        return view($this->activeTemplate . 'cookie', compact('pageTitle', 'cookie'));
    }

    public function policyPages($slug, $id)
    {
        $data = Frontend::where('template', activeTemplateName())->where('id', $id)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle = $data->data_values->title;
        return view($this->activeTemplate . 'policy', compact('data', 'pageTitle'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font') . DIRECTORY_SEPARATOR . 'RobotoMono-Regular.ttf';
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 175, 175, 175);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|unique:subscribers',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }
        $subscriber = new Subscriber();
        $subscriber->email = $request->email;
        $subscriber->save();
        return response()->json(['success' => 'Subscribed successfully']);
    }

    public function checkUsername(Request $request)
    {
        $id = User::where('username', $request->referrer)->first();
        if ($id == '') {
            return response()->json(['success' => false, 'msg' => "<small class='help-block text--danger'><strong>Referrer Name Not Found</strong></small>"]);
        } else {
            return response()->json(['success' => true, 'msg' => "<small class='help-block text--success'><strong>Referrer Name Matched</strong></small>
                     <input type='hidden' id='referrer_id' value='$id->id' name='referrer_id'>"]);
        }
    }

    public function userPosition(Request $request)
    {

        if ($request == '') {
            return response()->json([
                'success' => false,
                'msg' => "<span class='help-block text--danger'><strong>Inter Referral name first</strong></span>"
            ]);
        } else {
            $user = User::where('username', $request->referrer)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'msg'     => ""
                ]);
            }
            $positioner = Mlm::getPositioner($user, $request->position);
            $join_under = $positioner;
            $position = $request->position;
            if ($position == "left")
                $position = 'Left';
            else {
                $position = 'Right';
            }
            return response()->json(['success' => true, 'msg' => "<small class='help-block text--success'><strong>Your are joining under $join_under->username at $position  </strong></small>"]);
        }
    }


    public function plans()
    {
        $pageTitle = 'Plans';
        $plans     = Plan::where('status', 1)->get();
        $sections  = Page::where('tempname', $this->activeTemplate)->where('slug', 'plan')->first();

        return view($this->activeTemplate . 'plans', compact('pageTitle', 'plans', 'sections'));
    }


    public function checkRechargePin(Request $request)
    {
        if (!$request->recharge_pin) {
            return response()->json([
                'success' => false,
                'msg' => "<span class='help-block text--danger'><strong>First enter your recharge PIN</strong></span>"
            ]);
        }
        $general = GeneralSetting::first();
        $rechargePin = Recharge::where('pin_no', $request->recharge_pin)->first();
        $plan = Plan::where('id', $request->plan_id)->first();

        if (!$rechargePin) {
            return response()->json([
                'success' => false,
                'msg' => "<span class='help-block text--danger'><strong>You provided wrong recharge PIN </strong></span>"
            ]);
        } else if ($rechargePin->amount <  $plan->price) {
            return response()->json([
                'success' => false,
                'msg'     => "Recharge PIN amount insufficient for purchase, plan price: " .   $general->cur_sym . showAmount($plan->price),
            ]);
        } else if ($rechargePin->status == 1) {
            return response()->json([
                'success' => false,
                'msg' => "<span class='help-block text--danger'><strong>Used Recharge PIN!</strong></span>"
            ]);
        } else if ($rechargePin->pin_no != $request->recharge_pin) {
            return response()->json([
                'success' => false,
                'msg' => "<span class='help-block text--danger'><strong>You provided wrong recharge PIN!</strong></span>"
            ]);
        }

        return response()->json([
            'success' => true,
            'msg'     => "Valid and available PIN",
        ]);
    }
}
