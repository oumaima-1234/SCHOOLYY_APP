<?php

namespace App\Http\Controllers;

use App\Models\Cours;

class CoursController extends Controller
{
    public function index()
    {
        return response()->json(
            Cours::all(),
            200,
            [],
            JSON_PRETTY_PRINT );
    }
}