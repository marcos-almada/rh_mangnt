<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    //
    public function index()
    {
        //
        Gate::authorize('admin');

        // display admin home page
        return view('home');
    }
}
