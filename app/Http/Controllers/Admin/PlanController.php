<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $pageTitle    = 'Plans';
        $plans        = Plan::oldest('id')->get();
        $emptyMessage = 'Plan not found';
        return view('admin.plan', compact('pageTitle', 'plans', 'emptyMessage'));
    }

    public function store(Request $request)
    {
        $this->validation($request);
        $oldPrice = Plan::where('price',$request->price)->first();
        $oldPV = Plan::where('pv',$request->pv)->first();
        $oldBV = Plan::where('bv',$request->bv)->first();

        if ($request->price < $oldPrice) {
            $notify[] = ['error', 'Plan Price can not be less than existing plan'];
            return back()->withNotify($notify);
        }
        if ($request->pv < $oldPV) {
            $notify[] = ['error', 'Plan PV can not be less than existing plan'];
            return back()->withNotify($notify);
        }
        if ($request->bv < $oldBV) {
            $notify[] = ['error', 'Plan BV can not be less than existing plan'];
            return back()->withNotify($notify);
        }
        $plan = new Plan;
        $this->toDatabase($plan, $request, true);
        $notify[] = ['success', 'Plan created successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $plan     = Plan::findOrFail($id);
        // Check lesser plans
        $lesserPlans =  Plan::where('id', '<', $plan->id)->get();
        foreach ($lesserPlans as $lesserPlan) {
            if ($lesserPlan->bv > $request->bv) {
                $notify[] = ['error', 'Oops! You can not increase BV of a plan if lesser plans have lesser BV'];
                return back()->withNotify($notify);
            }
            elseif ($lesserPlan->pv > $request->pv) {
                $notify[] = ['error', 'Oops! You can not increase PV of a plan if lesser plans have lesser PV'];
                return back()->withNotify($notify);
            }
            elseif ($lesserPlan->price > $request->price) {
                $notify[] = ['error', 'Oops! You can not increase Price of a plan if lesser plans have lesser price'];
                return back()->withNotify($notify);
            }
        }
        
        $greaterPlans =  Plan::where('id', '>', $plan->id)->get();
        // return [
        //     $plan, $greaterPlans
        // ];
        foreach ($greaterPlans as $greaterPlan) {
            if ($greaterPlan->bv < $request->bv) {
                $notify[] = ['error', 'Oops! You can not increase BV of a plan if higher plans have higher BV'];
                return back()->withNotify($notify);
            }
            elseif ($greaterPlan->pv < $request->pv) {
                $notify[] = ['error', 'Oops! You can not increase PV of a plan if higher plans have higher PV'];
                return back()->withNotify($notify);
            }
            elseif ($greaterPlan->price < $request->price) {
                $notify[] = ['error', 'Oops! You can not increase Price of a plan if higher plans have higher price'];
                return back()->withNotify($notify);
            }
        }

      
        $this->toDatabase($plan, $request, $request->status);
        $notify[] = ['success', 'Plan updated successfully'];
        return back()->withNotify($notify);
    }

    protected function toDatabase($plan, $request, $status = null)
    {
        $plan->name                 = $request->name;
        $plan->price                = $request->price;
        $plan->bv                   = $request->bv;
        $plan->pv                   = $request->pv;
        $plan->binary_perc          = $request->binary_perc;
        $plan->daily_match          = $request->daily_match;
        $plan->referral_commission  = $request->referral_commission;
        $plan->tree_commission      = $request->tree_commission;
        $plan->stockiest_commission = $request->stockiest_commission;
        $plan->save();
    }

    protected function validation($request)
    {
        $request->validate([
            'name'                => 'required',
            'price'               => 'required|numeric|gt:0',
            'bv'                  => 'required|numeric|gte:0',
            'pv'                  => 'required|numeric|gte:0',
            'referral_commission' => 'required',
            'tree_commission'     => 'required|numeric|gte:0',
            'binary_perc'     => 'required',
            'daily_match'     => 'required',
        ]);
    }

    public function status($id)
    {
        $plan         = Plan::findOrFail($id);
        $plan->status = $plan->status ? 0 : 1;
        $plan->save();

        $notify[] = ['success', 'Plan Status successfully'];
        return back()->withNotify($notify);
    }
}
