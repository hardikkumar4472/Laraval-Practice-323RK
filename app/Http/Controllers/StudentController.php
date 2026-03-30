<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller
{
    public function show($id, $name){
        if(!preg_match('/^[0-9]+$/', $id)) {
            return "Invalid ID: Only numbers (0-9) are allowed.";
        }
        if(!preg_match('/^[a-zA-Z]+$/', $name)) {
            return "Invalid Name: Only alphabets (a-z, A-Z) are allowed.";
        }
        return view('student', compact('id', 'name'));
    }
}
