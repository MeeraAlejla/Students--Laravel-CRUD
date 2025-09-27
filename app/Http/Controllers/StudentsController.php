<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Students::all();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Students::create([
            'name'  => $request->name,
            'email' => $request->email,
            'age'   => $request->age,
        ]);
         return redirect()->route('students.index')->with('success', 'The Student Added Successfuly');

    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $students = Students::findOrFail($id);
        return view('students.edit', compact('students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $students = Students::findOrFail($id);
        $students->update([
            'name'  => $request->name,
            'email' => $request->email,
            'age'   => $request->age,
        ]);

        return redirect()->route('students.index')->with('success', 'The Student Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $students = Students::findOrFail($id);
         $students->delete(); 
        return redirect()->route('students.index')->with('success', 'The Student Deleted Successfuly');
    }
}
