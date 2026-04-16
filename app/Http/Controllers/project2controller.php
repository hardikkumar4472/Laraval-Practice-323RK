<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class project2controller extends Controller
{
    public function show(){
        $product=['product1', 'product2'];
        return view('project2',['products'=>$product]);
    }
}
