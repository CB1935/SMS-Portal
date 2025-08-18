<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Subscribe;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function index(Request $request){

        $data['subscribes'] = Subscribe::where('for','reseller')->where('used_id',auth('customer')->user()->id)->get();
        return  view('customer.subscribe.index',$data);
    }
}
