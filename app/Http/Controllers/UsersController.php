<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersController extends Controller
{
    function index()
    {

        //  return "Welcome Controll";
          return view('test');

        // return response([
        //     'id' => 1,

        // ]);
    }
}
