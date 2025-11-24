<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;

class EtudiantController extends Controller
{
    public function index()
    {
        //return Etudiant::all();
        return response()->json(
            Etudiant::all(),
            200,
            [],
            JSON_PRETTY_PRINT );
    }
}
