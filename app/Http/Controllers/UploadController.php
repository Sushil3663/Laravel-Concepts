<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    //

    public function upload(Request $request)
    {
        $file = $request->file("file");

        echo $file->getClientOriginalName() . "<br>";
        // 1. Validate the file (type and size)
        $request->validate([
            'file' => 'required|mimes:jpg,png,pdf|max:2048',
        ]);

        if ($file->isValid()) {
            // $file->store("uploads");
            // 2. Store the file in the 'uploads' folder on the 'public' disk
            // This automatically generates a unique filename
            $path = $file->store('uploads', 'public');
            echo '' . $path . '';
            "<br>";
            $url = asset('storage/' . $path);
            echo '<a href="' . $url . '" target="_blank">View Uploaded File</a>';
            return "File uploaded successfully!";
        } else {
            return "File upload failed!";
        }
    }
}