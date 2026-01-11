<?php

namespace App\Http\Controllers;

use App\Models\Writer;
use Illuminate\Http\Request;

class WriterController extends Controller
{
    public function index()
    {
        $writer=Writer::all();
        if(!empty($writer)){
            return response()->json(['status=>suceses','info'=>$writer],202);
        }else{
             return response()->json(['status=>empty'],401);
        }
    }
    public function store(Request $request)
    {
        $writer = Writer::create([
            'name'=>$request->name,
            'email'=>$request->email,
        ]);
        if(!empty($writer)){
            return response()->json(['status=>succes','info'=>$writer],202);
        }else{
            return response()->json(['status=>faild',$request],401);
        }
    }


    public function show($id)
    {
        $writer=Writer::findOrFail($id);
        if(!empty($writer)){
            return response()->json(['status=>success',$writer],202);
        }else{
             return response()->json(['status=>not found'],status: 401);

        }
        
    }


    public function update(Request $request,  $id)
    {
        $writer=writer::findOrFail($id);
        if(!empty($writer)){
            $writer->update([
                'name'=>$request->name,
                'email'=>$request->email,
            ]);
        return response()->json(['status => updated',$writer],201);
        }else{
        return response()->json(['status => not found'],401);

        }
    }


    public function destroy($id)
    {
       $writer=Writer::findOrFail($id);
       if(!empty($writer)){
        $writer->delete();
        return response()->json(['statud=>deleted successfully'],201);
       }else{
        return response()->json(['status->not found'],401);
       }

        
    }
}
