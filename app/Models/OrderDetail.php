<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Order;

class OrderDetail extends Model
{
    use HasFactory;


    protected $fillable = ['order_id','product_id','product_name','quantity','price','amount','created_at','updated_at'];


    public function order(){
    	return $this->belongsTo(Order::class);
    }

}