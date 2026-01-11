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
        $writer= Writer::findOrFail($id);
        $newses= $writer->newses()->get();
        return response()-> json(['sttatus=>postes','info'=>$newses],201);
        
    }
    public function allNewsForAllWriters(){
        $writer=Writer::with('newses')->get();
        return response()-> json(['sttatus=>ALlWrtiresAndNewses','info'=>$writer],201);

    }

 
    public function store(Request $request,$id)
    {
     $writer=Writer::findOrFail($id);
     if(!empty($writer))
        {
            $news=$writer->newses()->create([
            'title'=>$request->title,
            'des'=>$request->des,
            'writer_id'=>$writer->id,
            ]);
            return response()-> json(['sttatus=>success','info'=>$news],201);
        }
            return response()-> json(['sttatus=>not fouund'],401);

    }


    public function update(Request $request, $id)
     {
         $news= News::find($id);
        $news->update([
            'title'=>$request->title,
            'des'=>$request->des,
        ]);
     return response()-> json($news);
    }


    public function destroyone($idnews)
    {
        $news=news::findOrFail($idnews);
        $news->delete();
         return response()-> json(['sttatus=> delete success'],201);

    }
      public function destroyall($idwriter)
    {
        $writer=Writer::findOrFail($idwriter);
        $writer->newses()->delete();
         return response()-> json(['sttatus=> delete success'],201);

    }
}
