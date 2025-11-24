<?php

namespace App\Http\Controllers;

use App\Models\Professeur;

class ProfesseurController extends Controller
{
    public function index()
    {
        //return Professeur::all();
        return response()->json(
            Directeur::all(),
            200,
            [],
            JSON_PRETTY_PRINT );
    }
}
