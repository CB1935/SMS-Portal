<?php

namespace App\Console\Commands;

use App\Events\SendMail;
use App\Models\CustomerPlan;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $emailTemplate = get_email_template('plan_expired');
        if (!$emailTemplate) {
            return Command::FAILURE;
        }
        $customerPlans = CustomerPlan::where('status','accepted')->where('is_current','yes')->whereNotNull('expire_date')->where('expiry_notified','no')->where('expire_date','<=',Carbon::now()->addDay(3))->limit(100)->get();
        foreach ($customerPlans as $customerPlan){
            if (isset($customerPlan->expire_date) && $customerPlan->expire_date) {
                $customerPlanPending = CustomerPlan::where('customer_id',$customerPlan->customer->id)->where('status','pending')->first();
                $date = Carbon::now();
                $renewDate = new \DateTime($customerPlan->expire_date);

                $diffDate = $renewDate->diff($date);
                $days = $diffDate->format('%a');
                Log::info($days);
                if (isset($customerPlan->plan->recurring_type) && $customerPlan->plan->recurring_type == 'monthly' || $customerPlan->plan->recurring_type == 'yearly') {
                    if ($days = 3 || $days = 1 || $days = 0) {
                        if (!$customerPlanPending){
                            $ex_plan=$customerPlan->plan;
                            if ($ex_plan->recurring_type == 'weekly') {
                                $time = \Illuminate\Support\Carbon::now()->addWeek();
                            } else if ($ex_plan->recurring_type == 'monthly') {
                                $time = Carbon::now()->addMonth();
                            } else if ($ex_plan->recurring_type == 'yearly') {
                                $time = Carbon::now()->addYear();
                            } else if ($ex_plan->recurring_type == 'custom') {
                                $date = json_decode($ex_plan->custom_date);
                                $time = isset($date->from) ? new \DateTime($date->from) : '';
                            }

                            $customerPlan->customer->customer_plans()->create([
                                'is_current' => 'no', 'payment_status' => 'unpaid', 'status' => 'pending', 'renew_date' => null, 'price' => $ex_plan->price,
                                'expire_date' => $time, 'plan_id' => $ex_plan->id,'sms_sending_limit' => $ex_plan->sms_sending_limit, 'max_contact' => $ex_plan->max_contact,
                                'contact_group_limit' => $ex_plan->contact_group_limit,'sms_unit_price' => $ex_plan->sms_unit_price, 'free_sms_credit' => $ex_plan->free_sms_credit,
                                'coverage_ids' => $ex_plan->coverage_ids, 'api_availability' => $ex_plan->api_availability, 'sender_id_verification' => $ex_plan->sender_id_verification,
                                'unlimited_sms_send' => $ex_plan->unlimited_sms_send, 'unlimited_contact' => $ex_plan->unlimited_contact,
                                'unlimited_contact_group' => $ex_plan->unlimited_contact_group,
                                'current_credit' => $customerPlan->current_credit + $ex_plan->free_sms_credit,
                                'current_credit_date' => now()->format('Y-m-d H:i:s'),
                            ]);

                        }
                        try {
                            $regTemp = str_replace('{customer_name}', $customerPlan->customer->fullname, $emailTemplate->body);
                            $route = route('paymentgateway::email.payment.process', ['id' => $customerPlan->plan_id]);
                            $regTemp = str_replace('{click_here}', "<a href=" . $route . ">" . trans('pay now') . "</a>", $regTemp);
                            // $regTemp = str_replace('{plan_expired_date}', $renewDate, $regTemp);
                            $regTemp = str_replace('{plan_expired_date}', $renewDate->format('Y-m-d'), $regTemp);
                            Log::info($route);
                            SendMail::dispatch($customerPlan->customer->email, $emailTemplate->subject, $regTemp);
                            $customerPlan->update(['expiry_notified' => 'yes']);

                            $notification = new Notification();
                            $notification->customer_id = $customerPlan->customer->id;
                            $notification->subject = $emailTemplate->subject;
                            $notification->details = $regTemp;
                            $notification->save();

                        } catch (\Exception $ex) {
                            Log::info($ex);
                            return Command::FAILURE;
                        }
                    }
                }else{
                    if ($days < 2) {
                        if (!$customerPlanPending){
                            $customerPlan->customer->plans()->create(['plan_id' => $customerPlan->plan->id, 'sms_limit' => $customerPlan->plan->sms_limit, 'price' => $customerPlan->plan->price,'contact_limit' => $customerPlan->plan->contact_limit,'device_limit' => $customerPlan->plan->device_limit,'daily_receive_limit' => $customerPlan->plan->daily_receive_limit,'daily_send_limit' => $customerPlan->plan->daily_send_limit,'is_current' => 'no','payment_status' => 'unpaid','status' => 'pending','renew_date'=>null,'recurring_type'=>$customerPlan->plan->recurring_type]);
                        }

                        try {
                            $regTemp = str_replace('{customer_name}', $customerPlan->customer->first_name . ' ' . $customerPlan->customer->last_name, $emailTemplate->body);
                            $route = route('paymentgateway::email.payment.process', ['id' => $customerPlan->plan_id]);
                            $regTemp = str_replace('{click_here}', "<a href=" . $route . ">" . trans('pay now') . "</a>", $regTemp);
                            // $regTemp = str_replace('{plan_expired_date}', $renewDate, $regTemp);
                            $regTemp = str_replace('{plan_expired_date}', $renewDate->format('Y-m-d'), $regTemp);
                            SendMail::dispatch($customerPlan->customer->email, $emailTemplate->subject, $regTemp);
                            $customerPlan->update(['expiry_notified' => 'yes']);

                            $notification = new Notification();
                            $notification->customer_id = $customerPlan->customer->id;
                            $notification->subject = $emailTemplate->subject;
                            $notification->details = $regTemp;
                            $notification->save();

                        } catch (\Exception $ex) {
                            Log::info($ex);
                            return Command::FAILURE;
                        }
                    }
                }
            }

        }
        return Command::SUCCESS;
    }
}
