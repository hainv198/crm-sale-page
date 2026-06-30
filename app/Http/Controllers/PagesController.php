<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about()
    {
        return view('weiboo-pages/about');
    }
    
    public function errorPage()
    {
        return view('weiboo-pages/errorPage');
    }
    
    public function faq()
    {
        return view('weiboo-pages/faq');
    }
    
}
