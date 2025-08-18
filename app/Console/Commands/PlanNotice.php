<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CustomerPlan;
use App\Models\Customer;
use App\Models\Wallet;
use App\Models\Notification;
use App\Models\BillingCredit;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Events\SendMail;
use Illuminate\Support\Facades\Log;

class PlanNotice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:plan-notice';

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
        $customerPlans = CustomerPlan::with(['plan','customer'])->where('status','accepted')->where('is_current','yes')->limit(50)->get();


        foreach ($customerPlans as  $customerPlan) {

            $plan = $customerPlan->plan;
            $customer = $customerPlan->customer;

            // if ($customerPlan->plan_type == 'prepaid') {

                $creditDate = Carbon::parse($customerPlan->current_credit_date);

                // $startOfMonth = $creditDate->copy()->startOfMonth();
                // $endOfMonth = Carbon::now()->endOfMonth();
                $startOfMonth = $creditDate->copy()->startOfMonth();
                $endOfMonth = Carbon::now();

                $totalQueueCreditCost = $customer->message_logs()
                    ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->sum('credit_cost');


                // $percentageUsed = floor(($totalQueueCreditCost / $customerPlan->current_credit) * 100);
                if ($customerPlan->current_credit > 0) {
                    $percentageUsed = floor(($totalQueueCreditCost / $customerPlan->current_credit) * 100);
                } else {
                    $percentageUsed = 0; // or handle it differently if needed
                }
                Log::info('Percentage Used: ' . $percentageUsed . '%');

                $notification = new Notification();
                $notification->customer_id = $customer->id;
                $data = [
                    'name' => 'credit_percentage',
                ];
                $setting = $customer->settings()->where('name', 'credit_percentage')->first();
                $settingPercentage = 0;
                if ($setting) {
                    $settingPercentage = $setting->value;
                }else{
                    $setting = $customer->settings()->firstOrNew($data);
                    $setting->value = $percentageUsed;
                }

                $emailTemplate = get_email_template('credit_percentage');
                if ($emailTemplate) {
                    $subject = $emailTemplate->subject;
                    $regTemp = str_replace('{customer_name}', $customer->first_name . ' ' . $customer->last_name, $emailTemplate->body);
                    $regTemp = str_replace('{percentageUsed}', $percentageUsed, $regTemp);

                }else{
                    $subject = 'SMS Limit Usage';
                    $regTemp = "Dear {$customer->first_name},\nYou have used {$percentageUsed}% of your monthly postpaid SMS limit.";
                }

                if ($percentageUsed >= 100 && $settingPercentage < 100) {
                    SendMail::dispatch($customer->email, $subject, $regTemp);

                        $notification->subject = $subject;
                        $notification->details = $regTemp;
                        $notification->save();
                        $setting->value = $percentageUsed;
                        $setting->save();
                } elseif ($percentageUsed >= 85 && $settingPercentage < 85) {
                    SendMail::dispatch($customer->email, $subject, $regTemp);

                        $notification->subject = $subject;
                        $notification->details = $regTemp;
                        $notification->save();
                        $setting->value = $percentageUsed;
                        $setting->save();
                } elseif ($percentageUsed >= 50 && $settingPercentage < 50) {
                    SendMail::dispatch($customer->email, $subject, $regTemp);

                        $notification->subject = $subject;
                        $notification->details = $regTemp;
                        $notification->save();
                        $setting->value = $percentageUsed;
                        $setting->save();
                }else {
                    $setting->value = $percentageUsed;
                    $setting->save();
                }
            // }

        }
        return Command::SUCCESS;
    }
}
