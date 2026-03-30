<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // ✅ IMPORTANT: Import model

class StudentController extends Controller
{
    // GET all students
    public function index() {
        return Student::all();
    }

    // POST create student
    public function store(Request $request) {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required',
            'age' => 'required|integer'
        ]);

        return Student::create($request->all());
    }

    // GET single student
    public function show($id) {
        return Student::findOrFail($id); // ✅ better
    }

    // PUT update student
    public function update(Request $request, $id) {
        $student = Student::findOrFail($id);

        $student->update($request->all());

        return $student;
    }

    // DELETE student
    public function destroy($id) {
        return Student::findOrFail($id)->delete();
    }
}