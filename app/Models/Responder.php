<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responder extends Model
{
    use HasFactory;

    public function details()
    {
        return $this->hasMany(ResponderDetail::class, 'responder_id', 'id');
    }
    public function parent_details()
    {
        return $this->details()->whereNull('parent_id');
    }

}
