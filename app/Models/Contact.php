<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact';  // اسم الجدول كما هو
    protected $primaryKey = 'Id';      // المفتاح الأساسي من الكابيتال I

    public $timestamps = false;        // لا توجد created_at nor updated_at

    protected $fillable = [
        'name',
        'email',    
    ];
}
