<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Product;

class Tag extends Model
{
    use HasFactory;


    protected $fillable = ['name','slug','is_active','created_at','updated_at'];

    public function products(){
    	return $this->belongsToMany(Product::class);
    }
}