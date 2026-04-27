<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Models\UserExtra;
use App\Services\BinaryTreeService;
use App\Services\DynamicCompressionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DynamicCompressionController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    function index()
    {
       $stage = DynamicComprSetting::first();
        // return $stage->name_slug;
        return redirect()->route('user.dynamic-compression.stage', $stage->name_slug);
    }

    function stage($slug)
    {
        $pageTitle     = 'Board Structure';
        $user = Auth::user();
        $stage = DynamicComprSetting::where('name_slug', $slug)->first();
        if (!$stage) {
          return'ok';
        }
        
        $matrixSettings = DynamicComprSetting::all();
        $binaryBuilder = BinaryTreeService::dynamicComprBuilder($user->username, $stage->id, $stage->matrix);

        return view($this->activeTemplate . 'user.dynamic-compression', [
            'matrixSettings' => $matrixSettings,
            'stage' => $stage,
            'binaryBuilder' => $binaryBuilder,
            'pageTitle' => $pageTitle
        ]);
    }

    function LoadMore(Request $request)
    {
        $user = Auth::user();
        $stage = DynamicComprSetting::where('name_slug', $request->slug)->first();

        return BinaryTreeService::dynamicComprBuilder($request->username, $stage->id, 3);
    }
}
