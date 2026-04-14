<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function home()
    {
        return view('v_home');
    }

    public function tentang()
    {
        return view('V_tentang');
    }

    public function kontak()
    {
        return view('V_kontak');
    }
}
