<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserForm extends Controller
{
    //
    public function UserForm(Request $request)
    {

        $request->validate(
            $request->all(),
            [
                "name" => "required|min:2|max:100|string|regex:/^[a-zA-Z\s]+$/",
                "email" => "required|email",
                "message" => "required | uppercase"
            ],
            [
                "name.required" => "Name is required",
                "name.min" => "Name must be at least 2 characters",
                "name.max" => "Name must be less than 100 characters",
                "name.string" => "Name must be a string",
                "name.regex" => "Name can only contain letters and spaces",
                "email.required" => "Email is required",
                "email.email" => "Email must be a valid email address",
                "message.required" => "Message is required",
                "message.uppercase" => "Message must be uppercase"
            ]
        );

        // $data->validate(
        //     [
        //         "name" => "required|min:2|max:100|string|regex:/^[a-zA-Z\s]+$/",
        //         "email" => "required|email",
        //         "message" => "required | uppercase"
        //     ],
        //     [
        //         "name.required" => "Name is required",
        //         "name.min" => "Name must be at least 2 characters",
        //         "name.max" => "Name must be less than 100 characters",
        //         "name.string" => "Name must be a string",
        //         "name.regex" => "Name can only contain letters and spaces",
        //         "email.required" => "Email is required",
        //         "email.email" => "Email must be a valid email address",
        //         "message.required" => "Message is required",
        //         "message.uppercase" => "Message must be uppercase"
        //     ]
        // );
        // return view("user-form");
        echo "Name: " . $request->name . "<br>";
        echo "Email: " . $request->email . "<br>";
        echo "Message: " . $request->message . "<br>";
    }
}