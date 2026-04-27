<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\User1;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
  function index()
  {

    $users1 = DB::table('users1')->get();
    if (count($users1) > 1) {
      foreach ($users1 as $user1) {
        $user = User::where('id', $user1->id)->first();
        if ($user) {
          if ($user1->position == 1) {
            $user->position = 'left';
          }
          if ($user1->position == 2) {
            $user->position = 'right';
          }
          if ($user1->pos_id) {
            $referral = DB::table('users')->where('pos_id', $user1->pos_id)->first();
            $user->placement = $referral->username;
          }
          $user->plan_id = $user1->plan_id;
          $user->plan_price = $user1->plan_price;
          $user->rem_plan_price = $user1->rem_plan_price;
          $user->board_id = $user1->board_id;
          $user->last_board_bonus = $user1->last_board_bonus;
          $user->bonus_taken = $user1->bonus_taken;
          $user->stockiest = $user1->stockiest;
          $user->stockiest_code = $user1->stockiest_code;
          $user->stockiest_user_id = $user1->stockiest_user_id;
          $user->firstname = $user1->firstname;
          $user->lastname = $user1->lastname;
          $user->username = $user1->username;
          $user->email = $user1->email;
          $user->country_code = $user1->country_code;
          $user->mobile = $user1->mobile;
          $user->telegram_username = $user1->telegram_username;
          $user->balance = $user1->balance;
          $user->commission_wallet = $user1->commission_wallet;
          $user->bv_amount = $user1->bv_amount;
          $user->image = $user1->image;
          $user->address = $user1->address;
          $user->save();
        }

        set_time_limit(60 * 60);
      }
    }
  }
}
