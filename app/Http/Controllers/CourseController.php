<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function introduction() {
        return view('course.introduction');
    }

    public function basics() {
        return view('course.basics');
    }

    public function start() {
        return view('course.course_start');
    }

    public function variables() {
        return view('course.variables');
    }

    public function operators() {
        return view('course.operators');
    }

    public function arrays() {
        return view('course.arrays');
    }

    public function controlStructures() {
        return view('course.control_structures');
    }

    public function functions() {
        return view('course.functions');
    }

    public function fileHandling() {
        return view('course.file_handling');
    }

    public function oop() {
        return view('course.oop');
    }
}
