<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    use HasFactory;
    protected $fillable=['title','slug','image','author','author_role','author_photo','content','status','category_id'];
    public function category(){
        return $this->belongsTo(Category::class);
    }

}
