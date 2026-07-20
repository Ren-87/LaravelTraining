<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function about()
    {
        $name = "Renad";

        return view('about', compact('name'));
    }
}