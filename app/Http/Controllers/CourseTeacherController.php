<?php

namespace App\Http\Controllers;

use App\Models\CourseTeacher;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseTeacherController extends Controller
{
    public function ShowAllCoursesForAllTeacher()
    {
        $teacher=Teacher::with('courses')->get();
        return response()->json($teacher);
        
    }


    public function store(Request $request,$id)
    {
        $teacher=Teacher::findOrFail($id);
        $teacher->courses()->attach($request->courseId);
        $teacherC=$teacher->load('courses');

        return response()->json(['status=>ok',$teacherC],202);
        
    }

    /**
     * Display the specified resource.
     */
    public function show($Teacherid)
    {
        $teacher=Teacher::with('courses')->findOrFail($Teacherid);
        return response()->json(['status=>ok',$teacher],202);


    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher= Teacher::findOrFail($id);
        $teacher->courses()->syncWithoutDetaching($request->courseId);   
        return response()->json(['status=>a new addtion',$teacher],202);

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $teacher= Teacher::findOrFail($id);
        $teacher->courses()->detach(2);
        return response()->json(['status=>ok',$teacher],202);

        
    }
}
