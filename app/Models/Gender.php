<?php

namespace App\Models;

use GuzzleHttp\Handler\Proxy;
use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    protected $guarded=[''];


    public function products(){
        return $this->hasMany(Product::class);
    }
     
}
