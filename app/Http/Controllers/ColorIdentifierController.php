<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ColorIdentifierController extends Controller
{
    public function index()
    {
        return view('color-identifier');
    }
}