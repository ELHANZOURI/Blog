<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    public function scopePublishedAt($query){
        $query->where('published_at','<=',now());
    }
    public function scopeSearch($query){
        $query->where('featured',true);
    }
}
