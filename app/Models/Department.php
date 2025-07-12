<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // استيراد HasMany

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
    ];

    // علاقة: القسم يمكن أن يحتوي على عدة موظفين
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
