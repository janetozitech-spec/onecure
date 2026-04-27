<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index()
    {
        $pageTitle = 'Subscribers';
        $emptyMessage = 'No subscriber found';
        $subscribers = Subscriber::orderBy('id','desc')->paginate(getPaginate());
        return view('admin.subscriber.index', compact('pageTitle', 'emptyMessage', 'subscribers'));
    }

    public function sendEmailForm()
    {
        $pageTitle = 'Send Email to All Subscribers';
        return view('admin.subscriber.send_email', compact('pageTitle'));
    }

    public function remove(Request $request)
    {
        $request->validate(['subscriber' => 'required|integer']);
        $subscriber = Subscriber::findOrFail($request->subscriber);
        $subscriber->delete();

        $notify[] = ['success', 'Subscriber deleted successfully'];
        return back()->withNotify($notify);
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'body' => 'required',
        ]);
        $subscriber = Subscriber::first();
        if (!$subscriber){
            $notify[] = ['error','No subscribers found to send email'];
            return back()->withAlert();
        }

        $subscribers = Subscriber::all();
        foreach ($subscribers as $subscriber) {
            $receiver_name = explode('@', $subscriber->email)[0];
            sendGeneralEmail($subscriber->email, $request->subject, $request->body, $receiver_name);
        }
        $notify[] = ['success', 'Email sent to all subscribers successfully'];
        return back()->withNotify($notify);
    }
}
