<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $course = Course::all();
        return response()->json(['status=>ok','info'=>$course],201);

    }

    public function store(Request $request)
    {
        $course=Course::create([
            'name'=>$request->name,
        ]);
       return response()->json(['status=>ok','info'=>$course],201);

    }
    public function show( $id)
    {
     $course = Course::findOrFail($id);
     return response()->json(['status=>ok','info'=>$course],201);
    
    }

 
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
          $course->update([
            'name'=>$request->name,
        ]);
       return response()->json(['status=>ok','info'=>$course],201);

    }
 
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
       return response()->json(['status=>deleted','info'=>$course],201);

    } 
}
