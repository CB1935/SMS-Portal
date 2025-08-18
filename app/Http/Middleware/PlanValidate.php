<?php

namespace App\Http\Middleware;

use App\Models\BecameReseller;
use App\Models\BillingRequest;
use App\Models\Plan;
use Closure;
use Illuminate\Http\Request;

class PlanValidate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $customer=auth('customer')->user();
        $cache_in_seconds = env('CACHE_TIME');
        $cacheCustomerPLan = cache('current_plan_'.$customer->id);
        if (is_null($cacheCustomerPLan)) {
            $customerPLan=$customer->plan;
            $customerPLan = cache()->remember('current_plan_'.$customer->id, $cache_in_seconds, function () use ($customerPLan) {
                return $customerPLan;
            });
        } else {
            $customerPLan = $cacheCustomerPLan;
        }

        if($customer->type=='staff'){
            return $next($request);
        }

        if(!$customerPLan){
            $billingRequest=BillingRequest::where('customer_id', $customer->id)->where('status', 'pending')->first();
            if($billingRequest){
                $plan = Plan::find($billingRequest->plan_id);
                return redirect()->route('customer.trigger.plan',['plan_id'=>$plan->id]);
            }else{
                return redirect()->route('customer.billing.index');
            }
        }else{
            if(isset($customerPLan->expire_date) && $customerPLan->expire_date < now()){
                $validate_array=['customer.smsbox.compose.sent','customer.campaign.update','customer.campaign.store'
                ,'customer.sms.template','customer.dlt.campaign.store','customer.sender-id.store','customer.sender-id.update'
                ,'customer.from-group.store','customer.from-group.update','customer.keywords.store','customer.keywords.update'
                ,'customer.staff.store','customer.staff.update'];
                $crr_route_name=\Request::route()->getName();
                if(in_array($crr_route_name, $validate_array)){
                    return redirect()->route('customer.billing.index')->withErrors(['failed'=>'Your plan expired, please renew first']);
                }
            }
            $validate_array_staff=['customer.staff.index','customer.staff.create','customer.staff.edit','customer.staff.store','customer.staff.update'];
            $crr_route_name_staff=\Request::route()->getName();
            if(in_array($crr_route_name_staff, $validate_array_staff)){
                return abort('404');
            }
        }

        return $next($request);
    }
}
