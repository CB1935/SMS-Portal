<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicGateway extends Model
{
    use HasFactory;

    public function prefill(){
        return $this->belongsTo(GatewayPrefill::class, 'gateway_prefill_id', 'id')->withDefault();
    }
}
