<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\OrderDetail;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['order_date','customer_id','coupon_code_id','currency','sub_total_amount','discount_amount','shipping_amount','grand_total_amount','payment_method','payment_status','delivery_date','order_status','created_at','updated_at'];


    public function order_details(){
    	return $this->hasMany(OrderDetail::class);
    }

    public function customer(){
    	return $this->belongsTo(User::class,'customer_id','id');
    }

}