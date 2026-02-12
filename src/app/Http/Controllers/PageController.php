<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function top()
    {
        return view('top');
    }

    public function access()
    {
        return view('access');
    }
}
