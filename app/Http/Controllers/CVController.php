<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CVController extends Controller
{
    function identitas()
    {
        return view('cv.identitas');
    }
    function pendidikan()
    {
        return view('cv.pendidikan');
    }
}
