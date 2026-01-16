<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user= User::with('profile')->get();
        return response()->json([$user]);

    }

  

    public function store(Request $request)
    {
        $techer = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password) ,
        ]);
        $techer->profile()->create([
            'address'=>$request->address,
            'phone'=>$request->phone,
        ]);
        return response()->json(['status=>ok']);       
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $user =$request->user();
        $userWithProfile= $user->with('profile');   
        return response()->json([$userWithProfile]);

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
    public function update(Request $request)
    {
     $user=$request->user();
        $userupdate=$user->profile()->update([
            'address'=>$request->address,
            'phone'=>$request->phone,
        ]);
        return response()->json(['status=>ok']);       

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $user=$request->user();
        $user->profile()->delete();
        $user->delete();
        return response()->json(['status=>ok']);       

    }
}
