<?php

namespace App\Lib;

use App\Models\User;
use App\Models\Board;
use App\Models\BvLog;
use App\Models\Transaction;
use App\Models\CommissionLog;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Auth;

class Mlm {
    /**
     * User who subscribe a plan
     *
     * @var object
     */
    public $user;

    /**
     * Plan which subscribed by the user
     *
     * @var object
     */
    public $plan;

    /**
     * General setting
     *
     * @var object
     */
    public $setting;

    /**
     * Transaction number of whole process
     *
     * @var string
     */
    public $trx;

    /**
     * Initialize some global properties
     *
     * @param object $user
     * @param object $plan
     * @param string $trx
     * @return void
     */
    public function __construct($user = null, $plan = null, $trx = null) {
        $this->user    = $user;
        $this->plan    = $plan;
        $this->trx     = $trx;
        $this->setting = GeneralSetting::first();
    }

    /**
     * Get the positioner user object
     *
     * @param object $positioner
     * @param int $position
     * @return object;
     */

    public static function getPositioner($positioner, $position) {
        $getPositioner = $positioner;
        while (0 == 0) {
            $getUnder = User::where('pos_id', $positioner->id)->where('position', $position)->first(['id', 'pos_id', 'position', 'username']);
            if ($getUnder) {
                $positioner    = $getUnder;
                $getPositioner = $getUnder;
            } else {
                break;
            }
        }
        return $getPositioner;
    }

    /**
     * Give BV to upper positioners
     *
     * @return void
     */
    public function updateBv($user,$bv) {
      
        // $user = $this->user;
        // $bv   = $this->plan->bv;
        while (0 == 0) {
            $upper = User::where('id', $user->pos_id)->where('plan_id', '!=', 0)->first();
            if (!$upper) {
                break;
            }
         
            User::updateBinaryTeamPV($user, $bv, $take = 50);
            $bvlog          = new BvLog();
            $bvlog->user_id = $upper->id;
            // $extra          = $upper->userExtra;
            if ($user->position == 1) {
                // $extra->bv_left += $bv;
                // $extra->pv_left += $bv;
                // $extra->team_pv_left += $bv;
                $bvlog->position = '1';
            } else {
                // $extra->bv_right += $bv;
                // $extra->pv_right += $bv;
                // $extra->team_pv_right += $bv;
                $bvlog->position = '2';
            }
            // $extra->order_pv += $bv;
            // $extra->save();
            $bvlog->amount  = $bv;
            $bvlog->details = 'BV from ' . Auth::user()->username;
            $bvlog->save();
            return;
            //$user = $upper;
        }
    }

    /**
     * Give referral commission to immediate referrer
     *
     * @return void
     */
    public function referralCommission() {
        $user     = $this->user;
        $referrer = $user->referrer;
        $plan     = @$referrer->plan;

        if ($plan) {
            $amount = $plan->referral_commission;
            $referrer->commission_wallet += $amount;
            // $referrer->balance += $amount;
            $referrer->save();
            $trx = $this->trx;

            $transaction               = new Transaction();
            $transaction->user_id      = $referrer->id;
            $transaction->amount       = $amount;
            $transaction->post_balance = $referrer->commission_wallet;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->details      = 'Direct referral commission from ' . $user->username;
            $transaction->trx          = $trx;
            $transaction->save();

            $commission               = new CommissionLog();
            $commission->user_id      = $referrer->id;
            $commission->from_user_id = $user->id;
            $commission->amount       = $amount;
            $commission->post_balance = $referrer->commission_wallet;
            $commission->trx          = $trx;
            $commission->remark       = 'referral_commission';
            $commission->title        = 'Referral commission';
            $commission->details      = 'Direct referral commission from ' . $user->username;
            $commission->save();

            notify($referrer, 'REFERRAL_COMMISSION', [
                'amount'       => showAmount($amount),
                'username'     => $user->username,
                'currency'     => $this->setting->cur_text,
                'post_balance' => $referrer->balance,
            ]);
        }
    }

  

    /**
     * Give tree commission to upper positioner
     *
     * @return void
     */
    public function treeCommission() {
        $user   = $this->user;
        $amount = $this->plan->tree_commission;
        while (0 == 0) {
            $upper = User::where('id', $user->pos_id)->where('plan_id', '!=', 0)->first();
            if (!$upper) {
                break;
            }
            $upper->balance += $amount;
            $upper->save();

            $trx = $this->trx;

            $transaction               = new Transaction();
            $transaction->user_id      = $upper->id;
            $transaction->amount       = $amount;
            $transaction->post_balance = $upper->balance;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->details      = 'Tree commission from';
            $transaction->trx          = $trx;
            $transaction->save();

            $commission               = new CommissionLog();
            $commission->user_id      = $upper->id;
            $commission->from_user_id = $user->id;
            $commission->amount       = $amount;
            $commission->post_balance = $upper->balance;
            $commission->trx          = $trx;
            $commission->title        = 'Tree commission';
            $commission->remark       = 'tree_commission';
            $commission->details      = 'Tree commission';
            $commission->save();

            notify($upper, 'TREE_COMMISSION', [
                'amount'       => showAmount($amount),
                'currency'     => $this->setting->cur_text,
                'post_balance' => $upper->balance,
            ]);

            $user = $upper;
        }
    }

    /**
     * Update paid count users to upper positioner when user subscribe a plan
     *
     * @return void
     */
    public function updatePaidCount() {
        $user = $this->user;
        while (0 == 0) {
            $upper = User::where('id', $user->pos_id)->first();
            if (!$upper) {
                break;
            }

            $extra = $upper->userExtra;
            if ($extra) {
                if ($user->position == 'left') {
                    $extra->free_left -= 1;
                    $extra->paid_left += 1;
                } else {
                    $extra->free_right -= 1;
                    $extra->paid_right += 1;
                }
                $extra->save();
            }
            $user = $upper;
        }
    }

    /**
     * Update free count users to upper positioner when user register to this system
     *
     * @param object $user
     * @return void
     */
    public static function updateFreeCount($user,$pv) {
        $upper = User::where('id', $user->id)->first();
         User::updateBinaryTeamPV($upper,$pv, $take = 50);
         
        // while (0 == 0) {
        //     if (!$upper) {
        //         break;
        //     }

        //     $extra = $upper->userExtra;
        //     if ($extra) {
        //         if ($user->position == 1) {
        //             $extra->free_left += $pv;
        //             $extra->pv_left += $pv;
        //             $extra->team_pv_left += $pv;
        //         } else {
        //             $extra->free_right += $pv;
        //             $extra->pv_right += $pv;
        //             $extra->team_pv_right += $pv;
        //         }
        //         $extra->save();
        //     }

        //     $user = $upper;
        // }
    }

    /**
     * Check the time for giving the matching bonus
     *
     * @return boolean
     */
    public function checkTime() {
        $general = $this->setting;
        if ($general->matching_bonus_time == 'daily') {
            $day = Date('H');
            if (strtolower($day) != $general->matching_when) {
                return false;
            }
        }
        if ($general->matching_bonus_time == 'weekly') {
            $day = Date('D');
            if (strtolower($day) != $general->matching_when) {
                return false;
            }
        }
        if ($general->matching_bonus_time == 'monthly') {
            $day = Date('d');
            if (strtolower($day) != $general->matching_when) {
                return false;
            }
        }
        if (now()->toDateString() == now()->parse($general->last_paid)->toDateString()) {
            return false;
        }
        return true;
    }

    /**
     * Update the user BV after getting bonus
     *
     * @param object $general
     * @param object $uex
     * @param integer $paidBv
     * @param float $weak
     * @param float $bonus
     * @return void
     */
    public function updateUserBv($uex, $paidBv, $weak, $bonus) {
        $general = $this->setting;
        $user    = $uex->user;
        //cut paid bv from both
        // if ($general->cary_flash == 0) {
        //     $uex->bv_left -= $paidBv;
        //     $uex->bv_right -= $paidBv;
        //     $lostl = 0;
        //     $lostr = 0;
        // }

        //cut only weaker bv from both
        // if ($general->cary_flash == 1) {
        //     $uex->bv_left -= $weak;
        //     $uex->bv_right -= $weak;
        //     $lostl = $weak - $paidBv;
        //     $lostr = $weak - $paidBv;
        // }

        //cut all bv from both
        // if ($general->cary_flash == 2) {
        //     $uex->bv_left  = 0;
        //     $uex->bv_right = 0;
        //     $lostl         = $uex->bv_left - $paidBv;
        //     $lostr         = $uex->bv_right - $paidBv;
        // }
        // $uex->save();
        $bvLog = null;
        if ($paidBv != 0) {
            $bvLog[] = [
                'user_id'  => $user->id,
                'position' => 1,
                'amount'   => $paidBv,
                'details'  => 'Paid ' . showAmount($bonus) . ' ' . $general->cur_text . ' For ' . showAmount($paidBv) . ' BV.',
            ];
            $bvLog[] = [
                'user_id'  => $user->id,
                'position' => 2,
                'amount'   => $paidBv,
                'details'  => 'Paid ' . showAmount($bonus) . ' ' . $general->cur_text . ' For ' . showAmount($paidBv) . ' BV.',
            ];
        }
        // if ($lostl != 0) {
        //     $bvLog[] = [
        //         'user_id'  => $user->id,
        //         'position' => 1,
        //         'amount'   => $lostl,
        //         'details'  => 'Flush ' . showAmount($lostl) . ' BV after Paid ' . showAmount($bonus) . ' ' . $general->cur_text . ' For ' . showAmount($paidBv) . ' BV.',
        //     ];
        // }
        // if ($lostr != 0) {
        //     $bvLog[] = [
        //         'user_id'  => $user->id,
        //         'position' => 2,
        //         'amount'   => $lostr,
        //         'details'  => 'Flush ' . showAmount($lostr) . ' BV after Paid ' . showAmount($bonus) . ' ' . $general->cur_text . ' For ' . showAmount($paidBv) . ' BV.',
        //     ];
        // }

        if ($bvLog) {
            BvLog::insert($bvLog);
        }
    }

    /**
     * Get the under position user
     *
     * @param integer $id
     * @param integer $position
     * @return object
     */

    protected function getPositionUser($id, $position) {
        return User::where('pos_id', $id)->where('position', $position)->with('userExtra')->with('referrer', 'plan')->first();
    }

    /**
     * Get the under position user
     *
     * @param object $user
     * @return array
     */
    public function showTreePage($user) {
        if ($user->username != Auth::user()->username) {
            $this->checkMyTree($user);
        }
        $hands      = array_fill_keys($this->getHands(), null);
        $hands['a'] = $user;
        $hands['b'] = $this->getPositionUser($user->id, 1);
        if ($hands['b']) {
            $hands['d'] = $this->getPositionUser($hands['b']->id, 1);
            $hands['e'] = $this->getPositionUser($hands['b']->id, 2);
        }
        if ($hands['d']) {
            $hands['h'] = $this->getPositionUser($hands['d']->id, 1);
            $hands['i'] = $this->getPositionUser($hands['d']->id, 2);
        }
        if ($hands['e']) {
            $hands['j'] = $this->getPositionUser($hands['e']->id, 1);
            $hands['k'] = $this->getPositionUser($hands['e']->id, 2);
        }
        $hands['c'] = $this->getPositionUser($user->id, 2);
        if ($hands['c']) {
            $hands['f'] = $this->getPositionUser($hands['c']->id, 1);
            $hands['g'] = $this->getPositionUser($hands['c']->id, 2);
        }

        if ($hands['f']) {
            $hands['l'] = $this->getPositionUser($hands['f']->id, 1);
            $hands['m'] = $this->getPositionUser($hands['f']->id, 2);
        }

        if ($hands['g']) {
            $hands['n'] = $this->getPositionUser($hands['g']->id, 1);
            $hands['o'] = $this->getPositionUser($hands['g']->id, 2);
        }
        return $hands;
    }
    
    
    public function showTestTreePage($user) {
        if ($user->username != Auth::user()->username) {
            $this->checkMyTree($user);
        }
        $hands      = array_fill_keys($this->getHands(), null);
        $hands['a'] = $user;
        $hands['b'] = $this->getPositionUser($user->id, 1);
        if ($hands['b']) {
            $hands['d'] = $this->getPositionUser($hands['b']->id, 1);
            $hands['e'] = $this->getPositionUser($hands['b']->id, 2);
        }
        if ($hands['d']) {
            $hands['h'] = $this->getPositionUser($hands['d']->id, 1);
            $hands['i'] = $this->getPositionUser($hands['d']->id, 2);
        }
        if ($hands['e']) {
            $hands['j'] = $this->getPositionUser($hands['e']->id, 1);
            $hands['k'] = $this->getPositionUser($hands['e']->id, 2);
        }
        $hands['c'] = $this->getPositionUser($user->id, 2);
        if ($hands['c']) {
            $hands['f'] = $this->getPositionUser($hands['c']->id, 1);
            $hands['g'] = $this->getPositionUser($hands['c']->id, 2);
        }

        if ($hands['f']) {
            $hands['l'] = $this->getPositionUser($hands['f']->id, 1);
            $hands['m'] = $this->getPositionUser($hands['f']->id, 2);
        }

        if ($hands['g']) {
            $hands['n'] = $this->getPositionUser($hands['g']->id, 1);
            $hands['o'] = $this->getPositionUser($hands['g']->id, 2);
        }
        return $hands;
    }

    /**
     * Get single user in tree
     *
     * @param object $user
     * @return string
     */
    public function showSingleUserinTree($user) {

        $html = '';
        if ($user) {
            if ($user->plan_id == 0) {
                $userType = "free-user";
                $stShow   = "Free";
                $planName = '';
            } else {
                $userType = "paid-user";
                $stShow   = "Paid";
                $planName = @$user->plan->name;
            }

            $img     = getImage(fileManager()->profile()->user->path . '/' . $user->image);
            $refby   = @$user->referrer->fullname ?? '';
            $hisTree = route('user.binary.tree', $user->username);

            $extraData = " data-name=\"$user->fullname\"";
            $extraData .= " data-treeurl=\"$hisTree\"";
            $extraData .= " data-status=\"$stShow\"";
            $extraData .= " data-plan=\"$planName\"";
            $extraData .= " data-image=\"$img\"";
            $extraData .= " data-refby=\"$refby\"";
            $extraData .= " data-lpaid=\"" . @$user->userExtra->paid_left . "\"";
            $extraData .= " data-rpaid=\"" . @$user->userExtra->paid_right . "\"";
            $extraData .= " data-lfree=\"" . @$user->userExtra->free_left . "\"";
            $extraData .= " data-rfree=\"" . @$user->userExtra->free_right . "\"";
            $extraData .= " data-lbv=\"" . showAmount(@$user->userExtra->bv_left) . "\"";
            $extraData .= " data-rbv=\"" . showAmount(@$user->userExtra->bv_right) . "\"";
            $extraData .= " data-tlpv=\"" . showAmount(@$user->userExtra->team_pv_left) . "\"";
            $extraData .= " data-trpv=\"" . showAmount(@$user->userExtra->team_pv_right) . "\"";
            $html .= "<div class=\"user showDetails\" type=\"button\" $extraData>";
            $html .= "<img src=\"$img\" alt=\"*\"  class=\"$userType\">";
            $html .= "<p class=\"user-name\">$user->username</p>";
        } else {

            $img = getImage('assets/images/nouser.png');
            $html .= "<div class=\"user\" type=\"button\">";
            $html .= "<img src=\"$img\" alt=\"*\"  class=\"no-user\">";
            $html .= "<p class=\"user-name\">No User</p>";

        }

        $html .= " </div>";
        $html .= " <span class=\"line\"></span>";

        return $html;
    }

    /**
     * Get the mlm hands for tree
     *
     * @return array
     */
    public function getHands() {
        return ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'];
    }

    /**
     * Check the user is in my tree or not
     *
     * @param object $user
     * @return bool
     */
    protected function checkMyTree($user) {
        $topUser = User::where('id', $user->pos_id)->first(['id', 'pos_id']);
        if (!$topUser) {
            abort(401);
        }
        if ($topUser->id == Auth::user()->id) {
            return true;
        }
        $this->checkMyTree($topUser);
    }

    // public static function trackBoard($user)
    // {
    //     $general = GeneralSetting::first();
    //     $level   = 1;
    //     while (true) {
    //         $reference = $user->positioner;
    //         if (!$reference) {
    //             break;
    //         }

    //         $board = $reference->board;
    //         if ($board->matrix < $level) {
    //             $user = $reference;
    //             $level++;
    //             continue;
    //         }

    //         $reference->board_needed += 1;
    //         $reference->save();
    //         if ($reference->board_needed >= $board->total_refs) {
    //             $nextBoard = Board::where('id', $reference->board_id + 1)->first();
    //             if ($nextBoard) {
    //                 if ($general->direct_referral) {
    //                     $directUnderLeft  = User::where('ref_id', $reference->id)->where('position', 1)->where('board_id', $reference->board_id)->first();
    //                     $directUnderRight = User::where('ref_id', $reference->id)->where('position', 2)->where('board_id', $reference->board_id)->first();
    //                     if ($directUnderLeft && $directUnderRight) {
    //                         $reference->board_id     = $nextBoard->id;
    //                         $reference->board_needed = 0;
    //                         $reference->save();
    //                     }
    //                 } else {
    //                     $reference->board_id     = $nextBoard->id;
    //                     $reference->board_needed = 0;
    //                     $reference->save();
    //                 }
    //             }
    //         }

    //         $user = $reference;
    //         $level++;
    //     }
    // }

    public static function trackingBoard($user) {
        while (true) {
            $reference = $user->positioner;
            if (!$reference) {
                break;
            }

            $treeCount = self::treeUserCount($reference);

            $currentBoard = Board::where('id', $reference->board_id)->first();
            $nextBoard    = Board::where('status', 1)->where('id', '>', $reference->board_id)->first();

            if ($reference->board_id == 1) {
                $maxUsersCount    = pow(2, $currentBoard->matrix);
                $directRefByBoard = self::refByBoard($reference, 1);

                if ($maxUsersCount == $treeCount[$currentBoard->matrix] && $directRefByBoard) {
                    $reference->board_id = $nextBoard->id;
                    $reference->commission_wallet += $currentBoard->board_bonus;
                    $reference->last_board_bonus = $currentBoard->id;
                    $reference->save();

                    self::createTransaction($reference, $currentBoard->board_bonus, 'Bonus for ' . $currentBoard->name);
                }
            } else {
                $maxUsersCount = pow(2, $currentBoard->matrix);
                if ($maxUsersCount == $treeCount[$currentBoard->matrix]) {

                    $directRefByBoard = self::refByBoard($reference, $currentBoard->id);

                    if ($directRefByBoard && $reference->last_board_bonus != $currentBoard->id) {
                        $reference->commission_wallet += $currentBoard->board_bonus;
                        $reference->last_board_bonus = $currentBoard->id;
                        $reference->save();
                        self::createTransaction($reference, $currentBoard->board_bonus, 'Bonus for ' . $currentBoard->name);
                    }

                    $maxNoOfBonus   = $currentBoard->matrix;
                    $bonusNextLevel = $reference->bonus_taken + 1;

                    $currentBoardUserByLevel = self::treeUserCountByBoard($reference, $currentBoard->id, $bonusNextLevel);

                    if ($bonusNextLevel <= $maxNoOfBonus && $currentBoardUserByLevel == pow(2, $bonusNextLevel)) {
                        $reference->bonus_taken = $bonusNextLevel;
                        $reference->commission_wallet += $currentBoard->bonus[$bonusNextLevel];
                        $reference->save();

                        self::createTransaction($reference, $currentBoard->bonus[$bonusNextLevel], 'Bonus for tree user come to my board');

                        if ($bonusNextLevel >= $maxNoOfBonus && $directRefByBoard && $nextBoard) {
                            $reference->board_id    = $nextBoard->id;
                            $reference->bonus_taken = 0;
                            $reference->commission_wallet += $nextBoard->board_bonus;
                            $reference->last_board_bonus = $nextBoard->id;
                            $reference->save();
                            self::createTransaction($reference, $nextBoard->board_bonus, 'Bonus for ' . $nextBoard->name);
                        }
                    }

                }
            }

            $user = $reference;
        }

    }

    private static function refByBoard($user, $boardId) {
        $left  = User::where('ref_id', $user->id)->where('board_id', '>=', $boardId)->where('position', 1)->count();
        $right = User::where('ref_id', $user->id)->where('board_id', '>=', $boardId)->where('position', 2)->count();
        return $left >= 1 && $right >= 1;
    }

    private static function treeUserCountByBoard($user, $boardId, $level) {
        $firstLayers = User::where('pos_id', $user->id)->where('board_id', '>=', $boardId)->get();

        if ($level == 1) {
            return count($firstLayers);
        }

        if (count($firstLayers)) {
            $secondLayers = User::whereIn('pos_id', $firstLayers->pluck('id')->toArray())->where('board_id', '>=', $boardId)->get();
        }

        if ($level == 2) {
            return isset($secondLayers) ? count($secondLayers) : 0;
        }

        if (count($secondLayers)) {
            $threeLayers = User::whereIn('pos_id', $secondLayers->pluck('id')->toArray())->where('board_id', '>=', $boardId)->get();
        }

        return isset($threeLayers) ? count($threeLayers) : 0;
    }

    public static function treeUserCount($user) {
        $treeUserCount = [];

        $firstLayers = User::where('pos_id', $user->id)->get();

        $treeUserCount[1] = $firstLayers->count();

        if ($treeUserCount[1]) {
            $secondLayers = User::whereIn('pos_id', $firstLayers->pluck('id')->toArray())->get();
        }

        $treeUserCount[2] = isset($secondLayers) ? $secondLayers->count() : 0;

        if ($treeUserCount[2]) {
            $thirdLayers = User::whereIn('pos_id', $secondLayers->pluck('id')->toArray())->get();
        }

        $treeUserCount[3] = isset($thirdLayers) ? $thirdLayers->count() : 0;

        return $treeUserCount;
    }

    private static function createTransaction($user, $amount, $details, $boardId = 0, $level = 0) {
        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->board_id     = $boardId;
        $transaction->bonus_level  = $level;
        $transaction->amount       = $amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = $details;
        $transaction->trx          = getTrx();
        $transaction->save();
    }

    // public function boardCommission()
    // {
    //     $user = $this->user;
    //     $i    = 1;
    //     while (true) {
    //         $reference = $user->positioner;
    //         if (!$reference) {
    //             break;
    //         }
    //         $board = $reference->board;
    //         if ($board->matrix < $i) {
    //             $user = $reference;
    //             $i++;
    //             continue;
    //         }

    //         $commissionAmount = $board->bonus[$i];
    //         $reference->balance += $commissionAmount;
    //         $reference->save();
    //         $trx = $this->trx;

    //         $transaction               = new Transaction();
    //         $transaction->user_id      = $reference->id;
    //         $transaction->amount       = $commissionAmount;
    //         $transaction->post_balance = $reference->balance;
    //         $transaction->charge       = 0;
    //         $transaction->trx_type     = '+';
    //         $transaction->details      = 'Board Commission from ' . $user->username;
    //         $transaction->trx          = $trx;
    //         $transaction->save();

    //         $commission               = new CommissionLog();
    //         $commission->user_id      = $reference->id;
    //         $commission->from_user_id = $user->id;
    //         $commission->amount       = $commissionAmount;
    //         $commission->post_balance = $reference->balance;
    //         $commission->trx          = $trx;
    //         $commission->remark       = 'board_commission';
    //         $commission->title        = 'Board commission';
    //         $commission->details      = 'Get board commission';
    //         $commission->save();

    //         notify($reference, 'BOARD_COMMISSION', [
    //             'amount'       => showAmount($commissionAmount),
    //             'username'     => $user->username,
    //             'trx'          => $trx,
    //             'currency'     => $this->setting->cur_text,
    //             'post_balance' => $reference->balance,
    //         ]);
    //         $user = $reference;
    //         $i++;
    //     }
    // }
}
