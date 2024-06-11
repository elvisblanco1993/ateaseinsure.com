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

    public function personalInsurance()
    {
        return view('web.personal-insurance');
    }

    public function commercialInsurance()
    {
        return view('web.commercial-insurance');
    }

    public function quote()
    {
        return view('web.quote');
    }
}
