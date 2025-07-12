<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // استيراد HasMany

class Designation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
    ];

    // علاقة: المسمى الوظيفي يمكن أن يُسند لعدة موظفين
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
