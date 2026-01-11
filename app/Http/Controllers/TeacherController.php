<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teacher= Teacher::with('profile')->get();
        return response()->json($teacher);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $teacher= Teacher::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
        ]);
        $teacher->profile()->create([
            'address'=>$request->address,
            'phone'=>$request->phone,
        ]);
        return response()->json(['status=>ok'],201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $teacher= Teacher::with('Profile')->findOrFail($id);
        if(!empty( $teacher)){
            return response()->json($teacher);
        }
        return response()->json(['status=>not found'],400);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $teacher= Teacher::findOrFail($id);
        if(!empty($teacher)){
            $teacher->update([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>$request->password,
            ]);
            $teacher->profile()->update([
                'address'=>$request->address,
                'phone'=>$request->phone,
            ]);
            return response()->json(['status=>successfully'],status: 202);        

        }
        return response()->json(['status=>not found'],400);        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $teacher=Teacher::findOrFail($id);
        if(!empty($teacher)){
            $teacher->profile()->delete();
            $teacher->delete();
            return response()->json(['status=>deleted successfully'],201);
        }
        return response()->json(['status=>not found '],400);


    }
}
