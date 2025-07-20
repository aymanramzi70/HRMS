<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity; // لتسجيل الأنشطة
use Spatie\Activitylog\LogOptions; // لتخصيص تسجيل الأنشطة

class LeaveBalance extends Model
{
    use HasFactory, LogsActivity; // <--- أضف LogsActivity

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'total_days',
        'used_days',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_days' => 'decimal:2',
        'used_days' => 'decimal:2',
    ];

    /**
     * Get the employee that owns the leave balance.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the leave type that owns the leave balance.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Get the options for logging the activity.
     */
    public function getActivitylogOptions(): LogOptions // <--- أضف هذه الدالة لتسجيل الأنشطة
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
