<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use DB;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    //

    public function index()
    {
        // return View("welcome");
        // $users = DB::select("SELECT * FROM users");

        // $users = DB::table("students")->insert([
        //     "name" => "John Doe",
        //     "email" => "john@example.com",
        //     "phone" => "9810578044"
        // ]);
        // $users = DB::table("students")->get();
        // return view("welcome", ["students" => $users]);

        // $users = DB::table("students")->where("id", "=", 1)->update([
        //     "name" => "John Doe One",
        //     "email" => "john@example.com",
        //     "phone" => "9810578044"
        // ]);
        // $users = DB::table("students")->get();
        // return view("welcome", ["students" => $users]);

        // $users = DB::table("students")->where("id", "=", 3)->delete();
        // $users = DB::table("students")->get();
        // return view("welcome", ["students" => $users]);

        // return view("welcome", ["users" => $users]);

        // $users = DB::table("users")->select("id", "name", "email", "phone")->get();
        // return view("welcome", ["students" => $users]);
        // $students = Student::where("id", "=", 4)->first();
        // return view("welcome", ["students" => $students]);
        // $students = Student::find(4);
        // $students = [$students];
        // return view("welcome", ["students" => $students]);
        // $data = new Student;
        // echo $data->getName();
        // $students = Student::all();
        // return view("welcome", ["students" => $students]);

        $students = Student::insert([
            "name" => "Ram Rai",
            "email" => "ram@example.com",
            "phone" => "9810223366"
        ]);
        $students = Student::all();
        return view("welcome", ["students" => $students]);

        // $student = Student::find(6);
        // $student->timestamps = false; // Temporarily disable
        // $student->update([
        //     "name" => "Hari Rai",
        //     "email" => "hari@example.com",
        //     "phone" => "9810223366"
        // ]);

        // $students = Student::where('id', '=', 6)->update([
        //     "name" => "Sita Rai",
        //     "email" => "sita@example.com",
        //     "phone" => "9810223366"
        // ]);
        // $students = Student::all();
        // return view("welcome", ["students" => $students]);

        $students = Student::where('id', '=', 6)->delete();
        $students = Student::all();
        return view("welcome", ["students" => $students]);
    }

    // public function addUser()
    // {
    //     // return View("welcome");
    //     return DB::table("users")->insert(["name" => "John Doe", "email" => "john@example.com", "phone" => "9810578044"]);
    // }

    public function getUser()
    {
        return "Sushil Karki";
    }

    public function getName($name)
    {
        return "Hello, {$name}!";
    }
    public function about()
    {
        return view("about");
    }

    public function getEmail($email)
    {
        return view("email", ["mail" => $email]);
    }

    public function adminLogin()
    {
        if (View::exists("admin.admin")) {
            return view("admin.admin");
        } else {
            echo "Admin view not found";
        }
    }

    public function Component()
    {
        return view("ComponentBanner");
    }


}