<?php

namespace App\Http\Controllers;

use App\Models\Directeur;

class DirecteurController extends Controller
{
    public function index()
    {
        //return Directeur::all();
        return response()->json(
            Directeur::all(),
            200,
            [],
            JSON_PRETTY_PRINT );
    }
}