<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';  // اسم الجدول كما هو
    protected $primaryKey = 'Id';      // المفتاح الأساسي من الكابيتال I

    public $timestamps = false;        // لا توجد created_at nor updated_at

    protected $fillable = [
        'Id',
        'Code',
        'Nom',
        'Description',
        'Actions'
    ];
}
