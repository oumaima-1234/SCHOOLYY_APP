<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiants';   // اسم الجدول كما هو
    protected $primaryKey = 'Id';     // المفتاح الأساسي

    public $timestamps = false;       // لأنه لا توجد created_at و updated_at

    protected $fillable = [
        'Nom',
        'Prenom',
        'Grade',
        'Class',
        'GPA',
        'Attendance',
        'Actions'
    ];
}
