<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Directeur extends Model
{
    protected $table = 'directeur';   // اسم الجدول كما هو
    protected $primaryKey = 'Id';     // المفتاح الأساسي

    public $timestamps = false;       // لأنه لا توجد created_at و updated_at

    protected $fillable = [
        'Nom',
        'prenom',
        
    ];
}
