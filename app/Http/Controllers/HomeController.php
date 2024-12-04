<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home.welcome');
    }

    public function galeri()
    {
        return view('pages.home.galeri');
    }
}
