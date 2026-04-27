<?php

namespace App\Http\Controllers;

use App\Lib\Mlm;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Models\Plan;
use App\Models\User;
use App\Services\AutomaticUserPlacementService;
use Illuminate\Http\Request;
use App\Services\BinaryTreeService;
use App\Services\DynamicCompressionService;
use Illuminate\Support\Facades\Auth;

class BinaryTreeController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }
    
    public function binaryTree($user = null)
    {
        $pageTitle   = 'Binary Tree';
        $user = Auth::user();
        $binaryBuilder = BinaryTreeService::binaryBuilder($user->username, 3);
        
        return view($this->activeTemplate . 'user.new-tree', compact('pageTitle', 'binaryBuilder'));
    }
    public function newUserRegistration($placement,$position)
    {
        // return $position;
       if (!$placement && !$position) {
            return redirect()->back();
       }
        $pageTitle   = 'New User Registration';
        $info        = json_decode(json_encode(getIpInfo()), true);
        $mobile_code = @implode(',', $info['code']);
        $countries   = getCountryList();
        $stockiests  = User::where('status', 1)->where('stockiest', 1)->get();
        $mlm         = new Mlm;
        $user        = Auth::user();
      
        $plans = Plan::where('status', 1)->get();
        return view($this->activeTemplate . 'user.new-user-registration', compact('pageTitle', 'plans','user','position','placement','mobile_code', 'countries', 'stockiests'));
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

   

    function moreTree(Request $request)
    {
        $user = Auth::user();
        return BinaryTreeService::binaryBuilder($request->username, $request->depth);
    }
}
