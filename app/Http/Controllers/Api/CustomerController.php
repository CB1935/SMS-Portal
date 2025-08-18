<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuthorizationToken;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function checkBalance(Request $request){
        $authorizationToken= AuthorizationToken::where('access_token', $request->api_key)->first();
        if(!$authorizationToken){
            return response()->json(['response'=>'1003']);
        }

        $customer=Customer::where('id', $authorizationToken->customer_id)->first();
        if(!$customer){
            return response()->json(['response'=>'1001'], 404);
        }


        $wallet=$customer->wallet()->first();

        $data=[
          'credit'=>$wallet->credit,
        ];

        return response()->json(['data'=>$data], 200);
    }
    public function verify_auth(Request $request){

        // $user = auth()->user();

        // $tokenWithBearer = $request->header('Authorization');
        // $token = substr($tokenWithBearer, 7);

        // $authorizationToken= AuthorizationToken::where('access_token', $token)->first();

        // if(!$authorizationToken){
        //     return response()->json(['response'=>'1003']);
        // }

        // $user=Customer::where('id', $authorizationToken->customer_id)->first();

        // if(!$user){
        //     return response()->json(['response'=>'1001']);
        // }
        if(!$request->challenge){
            return response()->json([
                'errors' => [
                    [
                        'code' => '10002',
                        'title' => 'Authentication failed',
                        'detail' => 'No key found matching the ID with the provided secret.'
                    ]
                ]
            ], 200);
        }

        $challenge= $request->challenge;

        return response($challenge, 200)
        ->header('Content-Type', 'text/plain');
    }


}
