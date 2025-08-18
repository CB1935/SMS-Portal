<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CustomerPlan;
use App\Models\Customer;
use App\Models\Wallet;
use App\Models\BillingCredit;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PlanPostpaid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:plan-postpaid';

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
        $customerPlans = CustomerPlan::where('status','accepted')->where('plan_type','postpaid')->where('is_current','yes')->where('expiry_notified','no')->limit(50)->get();


        foreach ($customerPlans as  $customerPlan) {
            $previousBilling=BillingCredit::where('customer_id', $customerPlan->customer_id)
                ->where('month', Carbon::now()->format('F'))
                ->first();
            if ($previousBilling) {
                $this->info('Billing already exists for this month for customer ID: ' . $customerPlan->customer_id);
                continue;
            }

            $plan = $customerPlan->plan;
            if(isset($plan->recurring_type) && $plan->recurring_type == 'monthly' || $plan->recurring_type == 'yearly'){

                $plan_date =  Carbon::parse($customerPlan->updated_at);
                $now = Carbon::now();
                if ($plan_date->diffInMonths($now) === 1) {

                    $customer = $customerPlan->customer;

                    $oneMonthAgo = Carbon::now()->subMonth();

                    $totalCreditCost = $customer->message_logs()
                    ->where('created_at', '>=', $oneMonthAgo)
                    ->sum('credit_cost');
                    $nowMonth = Carbon::now()->format('F');

                    $customer_wallet = wallet::where('customer_id',$customer->id)->first();
                    $customer_wallet->credit  = $plan->sms_sending_limit + $customer_wallet->credit;
                    $customer_wallet->save();

                    $billingCredit = new BillingCredit();
                    $billingCredit->customer_id = $customer->id;
                    $billingCredit->month = $nowMonth;
                    $billingCredit->transaction_id = Str::random(12);
                    $billingCredit->amount = $totalCreditCost;
                    $billingCredit->save();

                    $customerPlan->update([
                        'updated_at' => $now,
                        'current_credit' => $customer_wallet->credit,
                        'current_credit_date' => now()->format('Y-m-d H:i:s'),
                    ]);
                }
            }
        }
        return Command::SUCCESS;
    }
}
