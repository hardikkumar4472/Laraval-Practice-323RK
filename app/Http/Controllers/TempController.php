<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TempController extends Controller
{
    public function show($id, $name, $course){
        $student=[
            'id'=>$id,
            'name'=>$name,
            'course'=>$course
        ];
        return view('student1', $student);
    }
}
