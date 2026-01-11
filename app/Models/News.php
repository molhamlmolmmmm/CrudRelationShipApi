<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use NunoMaduro\Collision\Writer;

class News extends Model
{
    use HasFactory;
    protected $fillable = [
        'title','des'
    ];
    public function writer(){
        return $this->belongsTo(Writer::class);
    }
}
