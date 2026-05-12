<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(){
        $courses = Course::all();
        $enrollments = Enrollment::all();
        return view('enrollment.index', compact('enrollments', 'courses'));
    }

    public function enroll(){
        $courses = Course::all();
        return view('enrollment.enroll', compact('courses'));
    }

    public function store(Request $req){
        // Handle course enrollment form submission
        // Process the enrollment data and save it to the database
        // return $req;  (for testing purpose)

        $enrollment = new Enrollment();  
            $enrollment->name = $req->name;
            $enrollment->email = $req->email;
            $enrollment->course_id = $req->course_id;
            $enrollment->save();
        // return $course; for testsing purpose
        toast("You have enrolled in the course successfully!","success");
        return redirect()->route('enrollment.create');
    }

    public function delete(string $id){
        // Handle course deletion
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->delete();
        toast("Enrollment deleted successfully!","success");
        return redirect()->route('enrollment.index');
    } 

    public function update(Request $req, string $id){
        $courses = Course::all();
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->name = $req->name;
        $enrollment->email = $req->email;
        $enrollment->course_id = $req->course_id;
        $enrollment->save();
        toast("Enrollment updated successfully!","success");
        return redirect()->route('enrollment.index', compact( 'courses'));
    }

    public function edit(string $id){
        $courses = Course::all();
        $enrollment = Enrollment::find($id);
        return view('enrollment.edit', compact('enrollment', 'courses'));
    }
}   
