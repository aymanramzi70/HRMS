<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // استيراد HasMany
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Designation extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name_ar',
        'name_en',
    ];

    // علاقة: المسمى الوظيفي يمكن أن يُسند لعدة موظفين
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
    public function getActivitylogOptions(): LogOptions // <--- أضف هذه الدالة
    {
        return LogOptions::defaults()
            ->logFillable() // سجل جميع الأعمدة التي يمكن تعبئتها (fillable)
            ->logOnlyDirty() // سجل فقط الأعمدة التي تم تغييرها
            ->dontSubmitEmptyLogs(); // لا تسجل إذا لم يكن هناك تغيير
    }
}
