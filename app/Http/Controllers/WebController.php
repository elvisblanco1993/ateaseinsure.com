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

    public function autoInsurance()
    {
        return view('web.truck-insurance');
    }

    public function generalInsurance()
    {
        return view('web.general-insurance');
    }

    public function professionalInsurance()
    {
        return view('web.professional-insurance');
    }

    public function contact()
    {
        return view('web.contact');
    }
}
