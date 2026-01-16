<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Models\Writer;
use NunoMaduro\Collision\Writer as CollisionWriter;
use PHPUnit\Runner\Baseline\Writer as BaselineWriter;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function allNewsForOneWriter($id)
    {
     
        
    }
    public function allNewsForAllWriters(){
       

    }

 
    public function store(Request $request,$id)
    {
     

    }


    public function update(Request $request, $id)
     {
      
    }


    public function destroyone($idnews)
    {
        

    }
      public function destroyall($idwriter)
    {
    
    }
}
