<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Middleware\CheckAge;

class AdminController extends Controller
{
    public function __construct(){
        $this->middleware('CheckAge');
    }
    public function index(){
        return "Testing Admin panel";
    }

}
