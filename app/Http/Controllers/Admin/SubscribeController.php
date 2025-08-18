<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscribe;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function subscribe_store(Request $request){

        $request->validate([
            'subscribe_email' => 'required|unique:subscribes,subscribe_email',
        ]);

        $subscribe = new Subscribe();
        $subscribe->subscribe_email = $request->subscribe_email;

        if ($request->customer_id) {
            $subscribe->used_id = decrypt($request->customer_id);
            $subscribe->for = 'reseller';
        }else{
            $subscribe->for = 'admin';
        }

        $subscribe->save();
        // Subscribe::create($request->all());
        return redirect()->back()->with('success','Subscribe successfully');
    }
    public function index(Request $request){

        $data['subscribes'] = Subscribe::where('for','admin')->get();
        return  view('admin.subscribe.index',$data);
    }
}
