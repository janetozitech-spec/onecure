<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recharge;
use Illuminate\Http\Request;

class RechargeController extends Controller {
    public function index() {
        $pageTitle    = 'Manage All Pin';
        $emptyMessage = 'No pin found';
        $recharges    = $this->rechargeData();
        return view('admin.recharge.index', compact('pageTitle', 'emptyMessage', 'recharges'));
    }

    public function used() {
        $pageTitle    = 'Manage Used Pin';
        $emptyMessage = 'No pin found';
        $recharges    = $this->rechargeData('used');
        return view('admin.recharge.index', compact('pageTitle', 'emptyMessage', 'recharges'));
    }

    public function unused() {
        $pageTitle    = 'Manage Unused Pin';
        $emptyMessage = 'No pin found';
        $recharges    = $this->rechargeData('unused');
        return view('admin.recharge.index', compact('pageTitle', 'emptyMessage', 'recharges'));
    }

    private function rechargeData($scope = null) {
        $recharge = Recharge::query();
        if ($scope) {
            $recharge->$scope();
        }

        $searchKey = request()->search;

        if ($searchKey) {
            $recharge->where(function ($query) use ($searchKey) {
                $query->where('pin_no', 'like', "%$searchKey%")->orWhereHas('user', function ($user) use ($searchKey) {
                    $user->where('username', $searchKey);
                });
            });
        }

        return $recharge->orderBy('id', 'DESC')->with(['user'])->paginate(getPaginate());
    }

    public function create(Request $request) {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'number' => 'required|integer|gt:0',
        ]);
        $number = $request->number;
        $amount = $request->amount;

        for ($i = 0; $i < $number; $i++) {
            $recharge         = new Recharge();
            $recharge->pin_no = generatePin();
            $recharge->amount = $amount;
            $recharge->save();
        }

        $notify[] = ['success', "Pin generate successfully"];
        return back()->withNotify($notify);
    }
}
