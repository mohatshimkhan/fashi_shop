<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Post;

class PostTag extends Model
{
    use HasFactory;


    protected $fillable = ['name','slug','is_active','created_at','updated_at'];


    public function posts(){
    	return $this->belongsToMany(Post::class);
    }

}