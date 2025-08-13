<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('pages.view', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|unique:students,email',
            'gender' => 'required|string',
            'field' => 'required|in:BSSE,BBA,MBBS',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student Added Succesfully ');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('pages.update', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|unique:students,email,' . $student->id,
            'gender' => 'required|string',
            'field' => 'required',
        ]);

      $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student Updated Succesfully ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
         return redirect()->route('students.index')->with('success', 'Student Deleted Succesfully ');
    }
}
