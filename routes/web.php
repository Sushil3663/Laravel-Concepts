<?php

use App\Http\Controllers\BladeContoller;
use App\Http\Controllers\MiddleWare;
use App\Http\Controllers\RouteGroup;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserForm;
use App\Http\Middleware\Check;
use App\Http\Middleware\CountryType;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, "index"]);

Route::post("/", [UserController::class, "addUser"]);

Route::get('/home/{name}', function ($name) {
    return view("home", ["name" => $name]);
});


Route::get('route', function () {
    return view("route", );
});

Route::get("user", [UserController::class, "getUser"]);

Route::get("/about", [UserController::class, "about"]);

Route::get("email/{email}", [UserController::class, "getEmail"]);


Route::get("admin", [UserController::class, "adminLogin"]);

Route::get("blade", [BladeContoller::class, "BladeUses"]);

Route::get("component", [UserController::class, "Component"]);

Route::view("form", "user-form");

Route::post("addUser", [UserForm::class, "UserForm"]);

Route::view("home/user/name", "NamedRoute")->name('hm');

Route::prefix("student")->group(function () {
    Route::get("/profile", [RouteGroup::class, "index"]);
    Route::get("/settings", [RouteGroup::class, "show"]);
    Route::get("/store", [RouteGroup::class, "store"]);
});



// Route::controller(RouteGroup::class)->group(function () {
//     Route::get("/index", "index");
//     Route::get("/show", "show");
//     Route::get("/store", "store");
// });



// Route::get("/middleware", [MiddleWare::class, "AgeCehck"])->middleware("web");

// Route::middleware("web")->group(function () {
//     Route::get("/profile", [RouteGroup::class, "index"]);
//     Route::get("/settings", [RouteGroup::class, "show"]);
//     Route::get("/store", [RouteGroup::class, "store"]);
// });

Route::get("/middleware", [MiddleWare::class, "AgeCehck"])->middleware(Check::class);

Route::prefix("student")->group(function () {
    Route::get("/profile", [RouteGroup::class, "index"])->middleware(Check::class);
    Route::get("/settings", [RouteGroup::class, "show"])->middleware([Check::class, CountryType::class]);
    Route::get("/store", [RouteGroup::class, "store"]);
});




Route::view("upload", "upload");
Route::post("upload", [UploadController::class, "upload"]);