<?php

namespace App\Http\Controllers\Api;

use App\Events\SendMail;
use App\Http\Controllers\Controller;
use App\Models\AuthorizationToken;
use App\Models\Contact;
use App\Models\CustomerNumber;
use App\Models\Report;
use Illuminate\Support\Facades\Validator;

use App\Models\Customer;
use App\Models\Number;
use App\Models\SenderId;
use App\Models\SentFail;
use App\Models\WhatsAppNumber;
use App\SmsProvider\SendSMS;
use App\WhatsAppProvider\SendMessageProcess;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class ComposeController extends Controller
{
    public function getSenderIds(Request $request){
        $authorizationToken= AuthorizationToken::where('access_token', $request->api_key)->first();
        if(!$authorizationToken){
            return response()->json(['response'=>'1003']);
        }
        $user=Customer::where('id', $authorizationToken->customer_id)->first();
        if(!$user){
            return response()->json(['response'=>'1001']);
        }

        $senderIds= SenderId::where('customer_id', $user->id)->get();
        return response()->json(['status'=>'success', 'data'=>$senderIds]);
    }
    public function sentCompose(Request $request)
    {
        $authorizationToken= AuthorizationToken::where('access_token', $request->api_key)->first();
        if(!$authorizationToken){
            return response()->json(['response'=>'1003']);
        }
        $customer=Customer::where('id', $authorizationToken->customer_id)->first();
        if(!$customer){
            return response()->json(['message'=>'Invalid Customer']);
        }
        if ($request->has('from')) {
            $formValue = $request->input('from');
            Log::info(preg_match('/^[A-Za-z0-9]{3,11}$/', $formValue));
            if (preg_match('/^\+?\d{1,4}[\s\-]?\(?\d{1,3}\)?[\s\-]?\d{3}[\s\-]?\d{4}$/', $formValue)) {
                $request['from_type'] = 'phone_number';
            }
            elseif (preg_match('/^[A-Za-z0-9]{3,11}$/', $formValue)) {
                $request['from_type'] = 'sender_id';
            } else {
                return response()->json(['message' => 'Invalid phone number or sender ID format.'], 400);
            }
        } else {
            return response()->json(['message' => 'The "from" field is required.'], 400);
        }
        if ($request->from_type == 'phone_number') {
            $validator = Validator::make($request->all(), [
                'from' => 'required',
                'body' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->messages()], 404);
            }
        } else if ($request->from_type == 'sender_id') {
            $validator = Validator::make($request->all(), [
                'from' => 'required',
                'body' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->messages()], 404);
            }
        }
        $messageFiles = [];
        $sendFailed = [];
        if ($request->mms_files) {

            foreach ($request->mms_files as $key => $file) {
                $messageFiles[] = $fileName = time() . $key . '.' . $file->extension();
                $file->move(public_path('uploads/'), $fileName);
            }
            $request['message_files'] = json_encode($messageFiles);
        }

        if (isset($request->schedule) && $request->schedule) {
            $sd = Carbon::createFromTimeString($request->schedule);
            $request['schedule_datetime'] = $sd;
        }
        $allToNumbers = [];
        $allGroupIds = [];
        $allContactIds = [];
        if(!$request->to){
            return response()->json(['message' => 'The "to" field is required.'], 400);
        }
        $toNumbers = explode(',', $request->to);
        foreach($toNumbers as $to_number){
            $allToNumbers[]=$to_number;
        }
        if ($request->from_type == 'phone_number') {
            $customerNumber= CustomerNumber::where('customer_id', $customer->id)->where('number', $request->from)->orWhere('number',"+".str_replace('+','',$request->from))->first();
            if(!$customerNumber){
                return response()->json(['response' => '1005']);
            }
            $number_form = $request->from;
        } else if ($request->from_type == 'sender_id') {
            $sender_id = SenderId::where('sender_id', $request->from)->where('status', 'approved')->first();
            if(!$sender_id){
                return response()->json(['response' => '1002']);
            }
            $number_form = $sender_id->sender_id;
        } else {
            $whatsAppNumber = $customer->whatsapp_numbers()->where('expire_date', '>', now())->where('number', $request->whatsapp_from_number)->first();
            if (!$whatsAppNumber) {
                return response()->json(['response' => '1010']);
            }
            $number_form = $whatsAppNumber->number;
        }

        $allToNumbers = array_unique($allToNumbers);


        $request['to'] = $allToNumbers;
        $request['numbers'] = json_encode(['from' => $number_form, 'to' => $allToNumbers]);
        $request['type'] = 'sent';

        $current_plan = $customer->plan;
        if (!$current_plan)
            return response()->json(['response' => '1017']);

        $wallet = $customer->wallet()->first();

        // Count Message Body
        $totalCount=1;
        $requestCharacters=$request->body;
        $characters=mb_strlen($requestCharacters, "UTF-8");
        if (strlen($requestCharacters) != strlen(utf8_decode($requestCharacters))) {
            if($characters && $characters > 70){
                $grandTotal=ceil($characters / 70);
                if($grandTotal > 1)
                    $totalCount= $grandTotal;
            }
        }else {
            if($characters && $characters > 160){
                $grandTotal=ceil($characters / 160);
                if($grandTotal > 1)
                    $totalCount= $grandTotal;
            }
        }


        $totalToNumbers= count($allToNumbers) * $totalCount;
        if ($wallet->credit < $totalToNumbers) {
            return redirect()->back()->with('fail', 'Doesn\'t have enough credit');
        }


        //send sms here using API
        if ($request->from_type == 'phone_number') {
            $number = Number::where('number', $number_form)->orWhere('number',"+".str_replace('+','',$number_form))->first();
        } else if ($request->from_type == 'sender_id') {
            $number = SenderId::where('sender_id', $number_form)->first();
        } else if ($request->from_type == 'whatsapp_number') {
            $number = WhatsAppNumber::where('number', $number_form)->orWhere('number',"+".str_replace('+','',$number_form))->first();
        }


        if (!$number)
            return response()->json(['response' => '1013'], 1018);

        $plain_sms=$current_plan->plain_sms;

        if ($request->from_type == 'phone_number') {
            $numb = $number->number;
            $fromType='number';
        } else if ($request->from_type == 'sender_id') {
            $numb = $number->sender_id;
            $fromType='sender_id';
        } else if ($request->from_type == 'whatsapp_number') {
            $numb = $number->number;
            $fromType='whatsapp';
        }


        //        DB::beginTransaction();
        try {
            $gateway=$number->gateway;
            if (!$gateway) {
                return response()->json(['response' => '1014']);
            }


            $newMessage = $customer->messages()->create($request->all());
            $totalCredit=$totalToNumbers * $plain_sms;


            //SMS Credit Managment
            $wallet->credit = $wallet->credit - $totalCredit;
            $wallet->save();


            $sms_queue = [];

            foreach ($allToNumbers as $to) {
                $newMessageFiles = null;
                if ($messageFiles) {
                    $newMessageFiles = $messageFiles;

                    array_walk($newMessageFiles, function (&$value, $index) {
                        $value = asset('uploads/' . $value);
                    });
                }
                if($request->from_type=='whatsapp_number'){
                    $to = 'whatsapp:'.$to;
                }
                $sms_queue[] = [
                    'message_id' => $newMessage->id,
                    'from' => $numb,
                    'to' => $to,
                    'from_type' => $fromType,
                    'schedule_datetime' => $request['schedule_datetime']?$request['schedule_datetime']:now(),
                    'body' => $request->body,
                    'dynamic_gateway_id' => $gateway->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 'sent',
                    'credit_cost' => $totalCount,
                    'plan_id' => $current_plan->plan_id,
                ];
            }

            $customer->sms_queues()->createMany($sms_queue);
            $customer->message_logs()->createMany($sms_queue);


            // if (!isset($request->isSchedule)) {
            //     $failedNumber = collect($sendFailed)->pluck('to');
            //     //        Send Mail
            //     try {
            //         $contacts = Contact::whereIn('number', $allToNumbers)->whereNotIn('number', $failedNumber)->get();
            //         foreach ($contacts as $contact) {
            //             if ($contact->email && $contact->email_notification == 'true') {
            //                 SendMail::dispatch($contact->email, 'New Message', $request->body);
            //             }
            //         }

            //     } catch (\Exception $ex) {
            //         Log::error($ex->getMessage());
            //     }
            // }

            if ($sendFailed) {
                SentFail::insert($sendFailed);
                $totalFailedMessages=count($sendFailed) * $totalCount;

                if ($request->from_type == 'phone_number') {
                    $wallet->non_masking_credit = $wallet->non_masking_credit + $totalFailedMessages;
                    $wallet->save();
                } else if ($request->from_type == 'sender_id') {
                    $wallet->masking_credit = $wallet->masking_credit + $totalFailedMessages;
                    $wallet->save();
                }

            }

        //            DB::commit();
            if (!$request->ajax()) {
                if ($sendFailed)
                    return response()->json(['response'=> '1015']);
                else
                    return response()->json(['response'=> '1016']);
            } else {
                if ($sendFailed)
                    return response()->json(['response' => '1015']);
                else
                    return response()->json(['response' => '1016']);
            }
        } catch (\Exception $ex) {
            Log::error($ex);
        //            DB::rollBack();
            return response()->json(['status' => 'failed', 'message' => $ex->getMessage()]);
        }
    }
    public function sentCompose_two(Request $request)
    {
        // $authorizationToken= AuthorizationToken::where('access_token', $request->api_key)->first();
        // if(!$authorizationToken){
        //     // return response()->json(['response'=>'1003']);
        //     return response()->json([
        //         'errors' => [
        //             [
        //                 'code' => '10002',
        //                 'title' => 'Authentication failed',
        //                 'detail' => 'No key found matching the ID with the provided secret.'
        //             ]
        //         ]
        //     ], 401);
        // }
        // $customer=Customer::where('id', $authorizationToken->customer_id)->first();
        $customer = auth()->user();

        if(!$customer){
            // return response()->json(['message'=>'Invalid Customer']);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Invalid Customer',
                            'detail' => 'Customer not found'
                        ]
                    ]
                ]);
        }
        if ($request->has('from')) {
            $formValue = $request->input('from');
            Log::info(preg_match('/^[A-Za-z0-9]{3,11}$/', $formValue));
            if (preg_match('/^\+?\d{1,4}[\s\-]?\(?\d{1,3}\)?[\s\-]?\d{3}[\s\-]?\d{4}$/', $formValue)) {
                $request['from_type'] = 'phone_number';
            }
            elseif (preg_match('/^[A-Za-z0-9]{3,11}$/', $formValue)) {
                $request['from_type'] = 'sender_id';
            } else {
                // return response()->json(['message' => 'Invalid phone number or sender ID format.'], 400);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Invalid Number or Sender ID',
                            'detail' => 'The provided phone number or sender ID is invalid.'
                        ]
                    ]
                ]);
            }
        } else {
            // return response()->json(['message' => 'The "from" field is required.'], 400);
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Missing Required Field',
                        'detail' => 'The from" field is required.'
                    ]
                ]
            ]);
        }
        if ($request->from_type == 'phone_number') {
            $validator = Validator::make($request->all(), [
                'from' => 'required',
                'text' => 'required',
            ]);
            if ($validator->fails()) {
                // return response()->json(['message' => $validator->errors()->messages()], 404);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Missing Required Field',
                            'detail' => $validator->errors()->messages()
                        ]
                    ]
                ]);
            }
        } else if ($request->from_type == 'sender_id') {
            $validator = Validator::make($request->all(), [
                'from' => 'required',
                'text' => 'required',
            ]);
            if ($validator->fails()) {
                // return response()->json(['message' => $validator->errors()->messages()], 404);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Missing Required Field',
                            'detail' => $validator->errors()->messages()
                        ]
                    ]
                ]);
            }
        }
        $messageFiles = [];
        $sendFailed = [];
        if ($request->mms_files) {

            foreach ($request->mms_files as $key => $file) {
                $messageFiles[] = $fileName = time() . $key . '.' . $file->extension();
                $file->move(public_path('uploads/'), $fileName);
            }
            $request['message_files'] = json_encode($messageFiles);
        }

        if (isset($request->schedule) && $request->schedule) {
            $sd = Carbon::createFromTimeString($request->schedule);
            $request['schedule_datetime'] = $sd;
        }
        $allToNumbers = [];
        $allGroupIds = [];
        $allContactIds = [];
        if(!$request->to){
            // return response()->json(['message' => 'The "to" field is required.'], 400);
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Missing Required Field',
                        'detail' => 'The to" field is required.'
                    ]
                ]
            ]);
        }
        $toNumbers = explode(',', $request->to);
        foreach($toNumbers as $to_number){
            $allToNumbers[]=$to_number;
        }
        if ($request->from_type == 'phone_number') {
            $customerNumber= CustomerNumber::where('customer_id', $customer->id)->where('number', $request->from)->orWhere('number',"+".str_replace('+','',$request->from))->first();
            if(!$customerNumber){
                // return response()->json(['response' => '1005']);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Invalid Number',
                            'detail' => 'The number provided in the "from" field is not associated with this customer.'
                        ]
                    ]
                ]);
            }
            $number_form = $request->from;
        } else if ($request->from_type == 'sender_id') {
            $sender_id = SenderId::where('sender_id', $request->from)->where('status', 'approved')->first();
            if(!$sender_id){
                // return response()->json(['response' => '1002']);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Invalid Sender ID',
                            'detail' => 'The number Sender ID is not associated with this customer.'
                        ]
                    ]
                ]);
            }
            $number_form = $sender_id->sender_id;
        } else {
            $whatsAppNumber = $customer->whatsapp_numbers()->where('expire_date', '>', now())->where('number', $request->whatsapp_from_number)->first();
            if (!$whatsAppNumber) {
                // return response()->json(['response' => '1010']);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Invalid WhatsApp Number',
                            'detail' => 'The provided number is not a valid WhatsApp number for this customer.'
                        ]
                    ]
                ]);
            }
            $number_form = $whatsAppNumber->number;
        }

        $allToNumbers = array_unique($allToNumbers);


        $request['to'] = $allToNumbers;
        $request['numbers'] = json_encode(['from' => $number_form, 'to' => $allToNumbers]);
        $request['type'] = 'sent';

        $current_plan = $customer->plan;
        if (!$current_plan){
            // return response()->json(['response' => '1017']);
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Plan Restrictions',
                        'detail' => 'Your current plan does not support this action. Upgrade to a higher plan.'
                    ]
                ]
            ]);
        }
        $wallet = $customer->wallet()->first();

        // Count Message Body
        $totalCount=1;
        $requestCharacters=$request->text;
        $characters=mb_strlen($requestCharacters, "UTF-8");
        if (strlen($requestCharacters) != strlen(utf8_decode($requestCharacters))) {
            if($characters && $characters > 70){
                $grandTotal=ceil($characters / 70);
                if($grandTotal > 1)
                    $totalCount= $grandTotal;
            }
        }else {
            if($characters && $characters > 160){
                $grandTotal=ceil($characters / 160);
                if($grandTotal > 1)
                    $totalCount= $grandTotal;
            }
        }


        $totalToNumbers= count($allToNumbers) * $totalCount;
        if ($wallet->credit < $totalToNumbers) {
            // return redirect()->back()->with('fail', 'Doesn\'t have enough sms');
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Insufficient SMS for Basic Plan',
                        'detail' => 'The Basic plan allows for limited SMS usage. Upgrade to a higher plan for more SMS credits.'
                    ]
                ]
            ]);
        }


        //send sms here using API
        if ($request->from_type == 'phone_number') {
            $number = Number::where('number', $number_form)->orWhere('number',"+".str_replace('+','',$number_form))->first();
        } else if ($request->from_type == 'sender_id') {
            $number = SenderId::where('sender_id', $number_form)->first();
        } else if ($request->from_type == 'whatsapp_number') {
            $number = WhatsAppNumber::where('number', $number_form)->orWhere('number',"+".str_replace('+','',$number_form))->first();
        }


        if (!$number)
            return response()->json(['response' => '1013'], 1018);

        $plain_sms=$current_plan->plain_sms;

        if ($request->from_type == 'phone_number') {
            $numb = $number->number;
            $fromType='number';
        } else if ($request->from_type == 'sender_id') {
            $numb = $number->sender_id;
            $fromType='sender_id';
        } else if ($request->from_type == 'whatsapp_number') {
            $numb = $number->number;
            $fromType='whatsapp';
        }


        //        DB::beginTransaction();
        try {
            $gateway=$number->gateway;
            if (!$gateway) {
                // return response()->json(['response' => '1014']);
                return response()->json([
                    'errors' => [
                        [
                            'code' => '10002',
                            'title' => 'Gateway Not Found',
                            'detail' => 'No valid SMS gateway found for this customer. Please ensure the customer has a configured gateway.'
                        ]
                    ]
                ]);
            }


            $newMessage = $customer->messages()->create($request->all());
            $totalCredit=$totalToNumbers * $plain_sms;


            //SMS Credit Managment
            $wallet->credit = $wallet->credit - $totalCredit;
            $wallet->save();


            $sms_queue = [];
            foreach ($allToNumbers as $to) {
                $newMessageFiles = null;
                if ($messageFiles) {
                    $newMessageFiles = $messageFiles;

                    array_walk($newMessageFiles, function (&$value, $index) {
                        $value = asset('uploads/' . $value);
                    });
                }
                if($request->from_type=='whatsapp_number'){
                    $to = 'whatsapp:'.$to;
                }
                $data_id = (string) Str::uuid();
                $sms_queue[] = [
                    'message_id' => $newMessage->id,
                    'from' => $numb,
                    'to' => $to,
                    'from_type' => $fromType,
                    'schedule_datetime' => $request['schedule_datetime']?$request['schedule_datetime']:now(),
                    'body' => $request->text,
                    'dynamic_gateway_id' => $gateway->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 'sent',
                    'data_id' => $data_id,
                    'credit_cost' => $totalCount,
                ];
            }


            $customer->sms_queues()->createMany($sms_queue);
            $customer->message_logs()->createMany($sms_queue);




            // if (!isset($request->isSchedule)) {
            //     $failedNumber = collect($sendFailed)->pluck('to');
            //     //        Send Mail
            //     try {
            //         $contacts = Contact::whereIn('number', $allToNumbers)->whereNotIn('number', $failedNumber)->get();
            //         foreach ($contacts as $contact) {
            //             if ($contact->email && $contact->email_notification == 'true') {
            //                 SendMail::dispatch($contact->email, 'New Message', $request->body);
            //             }
            //         }

            //     } catch (\Exception $ex) {
            //         Log::error($ex->getMessage());
            //     }
            // }

            if ($sendFailed) {
                SentFail::insert($sendFailed);
                $totalFailedMessages=count($sendFailed) * $totalCount;

                if ($request->from_type == 'phone_number') {
                    $wallet->non_masking_credit = $wallet->non_masking_credit + $totalFailedMessages;
                    $wallet->save();
                } else if ($request->from_type == 'sender_id') {
                    $wallet->masking_credit = $wallet->masking_credit + $totalFailedMessages;
                    $wallet->save();
                }

            }

            $successResponse=[
                "data"=>[
                    "id"=>$data_id
                ]
            ];

        //            DB::commit();
            if (!$request->ajax()) {
                if ($sendFailed)
                    // return response()->json(['response'=> '1015']);
                    return response()->json([
                        'errors' => [
                            [
                                'code' => '10002',
                                'title' => 'SMS Send Failed',
                                'detail' => 'There was an issue sending the SMS. Please try again later.'
                            ]
                        ]
                    ]);
                else
                    // return response()->json(['response'=> '1016']);
                    return response()->json($successResponse);

            } else {
                if ($sendFailed)
                    // return response()->json(['response' => '1015']);
                    return response()->json([
                        'errors' => [
                            [
                                'code' => '10002',
                                'title' => 'SMS Send Failed',
                                'detail' => 'There was an issue sending the SMS. Please try again later.'
                            ]
                        ]
                    ]);
                else
                    // return response()->json(['response' => '1016']);
                    return response()->json($successResponse);
            }
        } catch (\Exception $ex) {
            Log::error($ex);
        //            DB::rollBack();
            // return response()->json(['status' => 'failed', 'message' => $ex->getMessage()]);
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Send Failed',
                        'detail' => $ex->getMessage()
                    ]
                ]
            ]);
        }
    }
}
