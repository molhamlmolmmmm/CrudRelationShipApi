<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsController extends Controller
{
    public function hello(){
        return response()  ->json('status=>2');
    }
}
