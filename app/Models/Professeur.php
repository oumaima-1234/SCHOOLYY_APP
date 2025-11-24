<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    protected $table = 'professeurs';  // اسم الجدول كما هو
    protected $primaryKey = 'Id';      // المفتاح الأساسي من الكابيتال I

    public $timestamps = false;        // لا توجد created_at nor updated_at

    protected $fillable = [
        'Name',
        'Email',
        'Salary',
        'Exprience',
        'Department',
        'Subject',
        'Actions'
    ];
}
