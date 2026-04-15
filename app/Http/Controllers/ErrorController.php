<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ErrorController extends Controller
{
    /*
    ===========================
    * ER404
    ===========================
    */
    public function er404(){
        return view('erros.404');
    }
    /*
    ===========================
    * ER404
    ===========================
    */
}
