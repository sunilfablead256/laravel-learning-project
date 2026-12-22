<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about(){
        // return "This is about page";
        return view('about');
    }

    public function index(){
        return "All product listed here";
    }

    public function home(){
        $name = "Sunil";
        return view('home',compact('name'));
    }
}
