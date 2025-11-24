<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EtudiantController;
Route::get('/etudiants', [EtudiantController::class, 'index']);

use App\Http\Controllers\ProfesseurController;
Route::get('/professeurs', [ProfesseurController::class, 'index']);

use App\Http\Controllers\CoursController;
Route::get('/cours', [CoursController::class, 'index']);

use App\Http\Controllers\DirecteurController;//Contact
Route::get('/directeur', [DirecteurController::class, 'index']);

use App\Http\Controllers\ContactController;//Contact
Route::get('/contact', [ContactController::class, 'index']);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
