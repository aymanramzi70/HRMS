<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // استيراد BelongsTo
use Illuminate\Database\Eloquent\Relations\HasMany;   // استيراد HasMany
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;


class Employee extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'first_name_ar',
        'last_name_ar',
        'first_name_en',
        'last_name_en',
        'email',
        'phone_number',
        'address',
        'date_of_birth',
        'hire_date',
        'job_title_ar',
        'job_title_en',
        'department_ar',
        'department_en',
        'status',
        'department_id', // <--- إضافة هذا الحقل
        'designation_id', // <--- إضافة هذا الحقل
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
    ];



    // تعريف العلاقة مع جدول المستخدمين (اختياري في هذه المرحلة، لكن جيد للتخطيط المستقبلي)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveBalances(): HasMany // <--- أضف هذه الدالة
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaves(): HasMany // <--- أضف هذه الدالة
    {
        return $this->hasMany(Leave::class);
    }

    public function attendances(): HasMany // <--- تأكد من وجود هذه أيضاً
    {
        return $this->hasMany(Attendance::class);
    }
    public function department(): BelongsTo // <--- إضافة العلاقة مع قسم
    {
        return $this->belongsTo(Department::class);
    }
    public function designation(): BelongsTo // <--- إضافة العلاقة مع مسمى وظيفي
    {
        return $this->belongsTo(Designation::class);
    }
    public function getActivitylogOptions(): LogOptions // <--- أضف هذه الدالة
    {
        return LogOptions::defaults()
            ->logFillable() // سجل جميع الأعمدة التي يمكن تعبئتها (fillable)
            ->logOnlyDirty() // سجل فقط الأعمدة التي تم تغييرها
            ->dontSubmitEmptyLogs(); // لا تسجل إذا لم يكن هناك تغيير
    }
}
// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Employee extends Model
// {
//     //
// }
