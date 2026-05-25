<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BladeContoller extends Controller
{
    public function BladeUses()
    {
        $name = "Sushil";
        $list = ["PHP", "Laravel", "JavaScript", "dotNet"];
        return view("blade", ["name" => $name, "list" => $list]);
    }
}