<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // If model is Student, then Laravel will look for students table in the database
    // If you want to specify a different table name, you can use the following property:
    // protected $table = "student_table";

    // // Disable timestamps since your table doesn't have them
    // public $timestamps = false;

    // // Define which fields can be mass assigned
    // protected $fillable = ['name', 'email', 'phone'];

    // public function getName()
    // {
    //     return "Hello, I am a student!";
    // }

    use HasUuids;
    protected $keyType = 'string';  // If using UUID
    public $incrementing = false;    // If using UUID
    protected $fillable = ['name', 'email', 'phone', "age"];
}