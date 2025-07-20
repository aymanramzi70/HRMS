<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'default_days',
    ];

    // يمكن إضافة علاقات لاحقة إذا أردت تتبع الإجازات التي تنتمي لنوع معين
    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }
    public function getActivitylogOptions(): LogOptions // <--- أضف هذه الدالة
    {
        return LogOptions::defaults()
            ->logFillable() // سجل جميع الأعمدة التي يمكن تعبئتها (fillable)
            ->logOnlyDirty() // سجل فقط الأعمدة التي تم تغييرها
            ->dontSubmitEmptyLogs(); // لا تسجل إذا لم يكن هناك تغيير
    }
}
