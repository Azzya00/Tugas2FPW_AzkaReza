<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home() {
        $data = "Azka Reza Aditya - 5A Informatika";
        $angka = 2310631170127;
        return view('home', compact('data', 'angka'));
    }
}
