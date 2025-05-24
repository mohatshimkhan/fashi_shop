<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponCode extends Model
{
    use HasFactory;

    protected $fillable = ['code_name','code_type','code_value','start_date','end_date','minimum_billing','maximum_discount','is_active','created_at','updated_at'];
}
