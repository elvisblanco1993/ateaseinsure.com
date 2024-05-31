<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function home()
    {
        return view('web.home');
    }

    public function about()
    {
        return view('web.about');
    }

    public function products()
    {
        return view('web.products');
    }

    public function quote()
    {
        return view('web.quote');
    }
}
