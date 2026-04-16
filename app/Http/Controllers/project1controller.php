<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class project1controller extends Controller
{
    public function show($id){
        $student=['id'=>$id, 'name'=>'Hardik', 'course'=>'cse'];
        return view('project1',$student);
    }
}
