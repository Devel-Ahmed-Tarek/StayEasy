<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invest extends Model
{
    use HasFactory;

    public function property(){
        return $this->belongsTo(Property::class)->withDefault([
            "name" => 'N\A'
        ]);
    }

    public function user(){
        return $this->belongsTo(User::class)->withDefault([
            "name" => 'N\A'
        ]);
    }
}
