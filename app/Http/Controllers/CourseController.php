<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){
        $courses = Course::all();
        return view('course.index', compact('courses'));
    }

    public function enroll(){
        return view('course.enroll');
    }

    public function store(Request $req){
        // Handle course enrollment form submission
        // Process the enrollment data and save it to the database
        // return $req;  (for testing purpose)

        $course = new Course(); 
        $course->title = $req->course_name;
        $file = $req->file('course_image');
        if($file){
            $filename = time().'_'.$file->getClientOriginalName();
            // $file->move(public_path('course_images'), $filename);   OR
            $file->move("images/", $filename);
            // $course->image = 'images/'.$filename;  OR
            $course->image = "images/$filename";
        }
        
        $course->code = $req->course_code;
        $course->price = $req->course_price;
        $course->duration = $req->course_duration;
        $course->save();
        // return $course; for testsing purpose
        toast("You have enrolled in the course successfully!","success");
        return redirect('/courses/enroll');
    }

    public function delete(string $id){
        // Handle course deletion
        $course = Course::findOrFail($id);
        $course->delete();
        toast("Course deleted successfully!","success");
        return redirect('/courses');
    }

    public function update(Request $req, string $id){
        $course = Course::findOrFail($id);
        $course->title =$req->course_name;
        $course->code = $req->course_code;
        $file = $req->file('course_image');
        if($file){
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move("images/", $filename);
            $course->image = "images/$filename";
        }
        $course->price = $req->course_price;
        $course->duration = $req->course_duration;
        $course->save();
        toast("Course updated successfully!","success");
        return redirect('/courses');
    }

    public function edit(string $id){
        $course = Course::find($id);
        return view('course.edit', compact('course'));
    }
}
