<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentsRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class APIController extends Controller
{
    //

    public function get()
    {
        $data = Student::all();
        return response()->json([
            'message' => 'Data retrieved successfully',
            'data' => $data,
        ], 200)->header('Content-Type', 'application/json');

    }

    public function post(StudentsRequest $request)
    {
        $data = Student::create($request->validated());
        return response()->json([
            'message' => 'Data received successfully',
            'data' => $data,
        ]);
    }

    public function put(StudentsRequest $request, $id)
    {

        // Find the student or fail with 404
        $student = Student::find($id);
        $student->update($request->validated());


        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }



        // Update with only the fields you want to allow
        $student->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'age' => $request->input('age'),
        ]);

        return response()->json([
            'message' => 'Data updated successfully',
            'data' => $student
        ]);
    }

    public function delete(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }

        // $student->delete();
        $student->destroy($id);

        return response()->json([
            'message' => 'Data deleted successfully',
            'data' => $student
        ]);
    }
}