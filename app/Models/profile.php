<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class profile extends Model
{
    use HasFactory;
    protected $fillable = [
        'address','phone'
    ];
    public function user(){
        return $this->belongsTo(Teacher::class);
    }
}
