<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;


    protected $fillable = ['name','logo_image','email','phone','address','copyright','facebook','twitter','linkedin','pinterest','is_active','created_at','updated_at'];

}