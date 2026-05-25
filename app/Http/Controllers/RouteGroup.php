<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RouteGroup extends Controller
{
    //
    public function index()
    {
        return "This is the index method of RouteGroup controller.";
    }

    public function store()
    {
        return "This is the store method of RouteGroup controller.";
    }

    public function show()
    {
        return "This is the show method of RouteGroup controller. ID: ";
    }
}