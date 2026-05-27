<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Testcontroller extends Controller
{
    public function index()
    {
        return view('lesson.index');
    }

    public function create()
    {
        return view('lesson.create');
    }
    
    public function show()
    {
        return view('lesson.show');
    }
}
