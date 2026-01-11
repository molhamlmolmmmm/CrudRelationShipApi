<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','email','password'
    ];
     public function profile(){
        return $this->hasone(profile::class);
    }
     public function courses(){
        return $this ->belongsToMany(Course::class);
    }

}
