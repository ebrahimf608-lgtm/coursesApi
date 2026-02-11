<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instructor;

class InstructorController extends Controller
{
    public function index()
    {
        return response()->json(Instructor::all());
    }

    public function show($id)
    {
        $instructor = Instructor::find($id);
        if (!$instructor) return response()->json(['message' => 'Instructor not found'], 404);
        return response()->json($instructor);
    }
}
