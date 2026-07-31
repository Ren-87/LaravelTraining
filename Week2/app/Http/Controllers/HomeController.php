<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function about()
{
    $name = "Renad";
    $city = "Sakaka";
    $university = "Al-Jouf University";
    $isStudent = true;
    $grade = "A";

     $subjects = [
        "Software Engineering",
        "Database",
        "Web Development",
        "Artificial Intelligence"
    ];

    return view('about', compact(
        'name',
        'city',
        'university',
        'isStudent',
        'grade',
        'subjects'
    ));
}
}