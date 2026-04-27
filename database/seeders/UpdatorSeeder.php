<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Plan;
use App\Models\User;
use App\Models\Board;
use App\Models\UserExtra;
use App\Models\Transaction;
use Faker\Factory as Faker;
use App\Models\GeneralSetting;
use Illuminate\Database\Seeder;
use App\Models\AdminNotification;
use App\Models\BinaryJob;
use App\Models\BinaryPointHistory;
use App\Models\BinaryTeamHistory;
use App\Models\DynamicCompression;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Services\AutomaticUserPlacementService;
use App\Services\CommissionService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Log;

class UpdatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $general = GeneralSetting::first();

        if (!$general) {
            $this->command->error("Configuration data not found. Please ensure the Configuration table is seeded.");
            return;
        }

        /* User::where('updated_', 0)
            ->orderBy('id', 'ASC')
            ->chunk(100, function($users) {
                foreach ($users as $user) {
                    $refCheck = User::select('id', 'username')
                        ->where('id', $user->ref_id)
                        ->first();
                    $placementCheck = User::select('id', 'username')
                        ->where('id', $user->pos_id)
                        ->first();

                    $referral = $refCheck->username ?? null;
                    $placement = $placementCheck->username ?? null;
                    $position = ($user->position == 2) ? 'right' : (($user->position == 1) ? 'left' : null);

                    DB::transaction(function() use($user, $referral, $placement, $position) {
                        $user = User::find($user->id);
                        UserExtra::updateBinaryTeam($user, $user, 10);
                        
                        $plan = Plan::first();
                        UserExtra::updateBinaryTeamPV($user, $plan->pv, $user, 10);
                        UserExtra::updateBinaryPricePV($user, $plan->price, $user, 10);
                        UserExtra::updateBinaryTeamBV($user, $plan->bv, $user, 10);

                        $user->update([
                            'referral' => $referral,
                            'placement' => $placement,
                            'position' => $position,
                            'updated_' => 1,
                        ]);
                    });

                    set_time_limit(120);
                }
        }); */

        $users = User::take(1000)
            ->select('id', 'username', 'ref_id', 'pos_id', 'position')
            ->where('updated_', 0)
            ->orderBy('id', 'ASC')
            ->get();


        foreach ($users as $user) {
            try {
                $refCheck = User::select('id', 'username')
                    ->where('id', $user->ref_id)
                    ->first();
                $placementCheck = User::select('id', 'username')
                    ->where('id', $user->pos_id)
                    ->first();
    
                $referral = $refCheck->username ?? null;
                $placement = $placementCheck->username ?? null;
                $position = ($user->position == 2) ? 'right' : (($user->position == 1) ? 'left' : null);
    
                DB::transaction(function() use($user, $referral, $placement, $position) {
                    $user = User::find($user->id);
                    UserExtra::updateBinaryTeam($user, $user, 10);
                    
                    $plan = Plan::first();
                    UserExtra::updateBinaryTeamPV($user, $plan->pv, $user, 10);
                    UserExtra::updateBinaryPricePV($user, $plan->price, $user, 10);
                    UserExtra::updateBinaryTeamBV($user, $plan->bv, $user, 10);
    
                    $user->update([
                        'referral' => $referral,
                        'placement' => $placement,
                        'position' => $position,
                        'updated_' => 1,
                    ]);
                });
    
            } 
            catch (\Exception $e) {
                Log::info('Error occured');
                print_r($e);
            }
        }
    

        $this->command->info("Update completed successfully.");
    }

    private function truncateTables(array $models)
    {
        foreach ($models as $model) {
            $model::truncate();
        }
    }

    private function generateUniqueUsername($faker)
    {
        return str_replace('.', '_', $faker->unique()->userName);
    }

}
