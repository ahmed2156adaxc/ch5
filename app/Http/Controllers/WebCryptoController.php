<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebCryptoController extends Controller
{
    public function index()
    {
        return view('webcrypto.index');
    }
}
