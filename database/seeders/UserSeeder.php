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
use App\Models\DownlineHelper;
use App\Models\DynamicCompression;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Services\AutomaticUserPlacementService;
use App\Services\CommissionService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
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
    
        // 
        $this->truncateTables([
            // User::class,
            // DynamicCompression::class,
            // DownlineHelper::class,
            // UserExtra::class,
            // Transaction::class,
            // BinaryJob::class,
            // BinaryPointHistory::class,
            // BinaryTeamHistory::class,
            // AdminNotification::class,
        ]);

        $take = 84;
        for ($i = 0; $i < $take; $i++) {
            $referral = $i === 0 ? null : 'company';
            $referral = 'Alena_buckridge';
            $uniqueUsername = $i === 0 ? 'company' : $this->generateUniqueUsername($faker);
            $uniqueUsername = $this->generateUniqueUsername($faker);

            DB::transaction(function() use ($referral, $faker, $general, $uniqueUsername, $i) {                
                $userExist = User::select('id', 'username')->where('username', $uniqueUsername)->first();
                if ($userExist) {
                    $uniqueUsername = str_replace('.', '_', $faker->unique()->userName).rand(100, 120);
                }

                $user = User::create([
                    'referral' => $referral,
                    'username' => $uniqueUsername,
                    'email' => $faker->unique()->safeEmail,
                    'password' => Hash::make('123456'),
                    'firstname'    => $faker->firstName,
                    'lastname'     => $faker->lastName,
                    'board_id'     => 1,
                    // 'ref_id'       => 1,
                    // 'pos_id'       => $positioner->id,
                    'plan_id'           => 1,
                    'plan_price'       => 300,
                    'rem_plan_price'   => 30,
                    'stockiest' => ($i === 0) ? 1 : 0,
                    'stockiest_code' => ($i === 0) ? 'SC94145' : null,
                    // 'stockiest_id' => $data->stockiest,
                    // 'unique_id'        => $general->user_prefix . $lastID->id,
                    // 'position'     => $position,
                    'country_code' => 'NG',
                    'mobile'       => '32456734',
                    'status' => 1,
                    'ev'     => 1,
                    'sv'     => 1,
                    'ts'     => 0,
                    'tv'     => 1
                ]);

                $user->address = [
                    'address' => '',
                    'state'   => '',
                    'zip'     => '',
                    'country' => $faker->country,
                    'city'    => '',
                ];

                $user->save();
                
                //Transaction
                $transaction               = new Transaction();
                $transaction->trx_type     = '-';
                $transaction->user_id      = $user->id;
                $transaction->amount       = 300;
                $transaction->post_balance = $user->balance ?? 0;
                $transaction->charge       = 0;
                $transaction->trx          = getTrx();
                $transaction->details      = "purchase_plan";
                $transaction->details      = "Plan Purchase";
                $transaction->save();

                //Admin notification
                $adminNotification            = new AdminNotification();
                $adminNotification->user_id   = $user->id;
                $adminNotification->title     = 'New member registered';
                $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
                $adminNotification->save();
                
                UserExtra::create(['user_id' => $user->id]);
                
                // // Simulate automatic placement and team updates
                AutomaticUserPlacementService::addToPlacement($user->referral, $user);
                $user = User::find($user->id);
                UserExtra::updateBinaryTeam($user, $user, 10);
                
                $commissionService = new CommissionService();
                $plan = Plan::first();
                UserExtra::updateBinaryTeamPV($user, $plan->pv, $user, 10);
                UserExtra::updateBinaryPricePV($user, $plan->price, $user, 10);
                UserExtra::updateBinaryTeamBV($user, $plan->bv, $user, 10);
                $commissionService->directReferralCommission($user, $plan, $general);
                $commissionService->binaryBonusBV(10);
                $commissionService->binaryBonusPV(10);
            });

            set_time_limit(60*6);
        }

        $this->command->info("$take users have been generated successfully.");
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
