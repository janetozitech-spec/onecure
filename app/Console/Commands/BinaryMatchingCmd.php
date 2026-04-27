<?php

namespace App\Console\Commands;

use App\Models\BinaryJob;
use App\Models\BinaryWallet;
use App\Models\User;
use App\Models\UserExtra;
use App\Services\CommissionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BinaryMatchingCmd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'binary:pairing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->binaryWalletUpdator();
return;
        DB::beginTransaction();
        try {
            $commissionService = new CommissionService();
            $commissionService->binaryBonusBV(50);
            $commissionService->binaryBonusPV(50);
            // return 'ok';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    function binaryWalletUpdator()
    {
        $countRow =  BinaryJob::count();
        $take = 199;
        $timesRun = ceil($countRow / $take);
        $rank = 0;

        while ($rank <= $timesRun) {
            $offset = ($take * $rank);
            $rows = BinaryJob::take($take)->offset($offset)->get();

            foreach ($rows as $row) {
                if ($row) {
                    $user = User::where('username', $row->stop_at)->first();
                    $actor = User::where('username', $row->actor)->first();
                    DB::beginTransaction();
                    try {
                        if ($user && $row->type == 'bv' && !$row->actual_bv) {
                            UserExtra::updateBinaryTeamBV($user, $row->bv, $actor, 50);
                        }
                         elseif ($user && $row->type == 'pv' && !$row->actual_bv) {
                            UserExtra::updateBinaryTeamPV($user, $row->bv, $actor, 50);
                        } 
                        elseif ($user && $row->type == 'order_bv' && !$row->actual_bv) {
                            UserExtra::updateBinaryTeamBVPurchase($user, $row->bv, $actor, 50);
                        }
                        else if ($user) {
                            UserExtra::updateBinaryTeam($user, $actor, 50);
                        }

                        $row->delete();
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                    }
                }
            }

            $rank++;
        }

        return true;
    }
}
