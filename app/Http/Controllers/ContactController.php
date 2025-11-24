<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        //return Contact::all();
        return response()->json(
            Contact::all(),
            200,
            [],
            JSON_PRETTY_PRINT );
    }
}