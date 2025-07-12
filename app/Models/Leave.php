<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'status',
        'approved_by',
        'rejection_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // علاقة مع الموظف الذي قدم الطلب
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // علاقة مع نوع الإجازة
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    // علاقة مع المستخدم الذي وافق على الإجازة
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Mutator لحساب total_days تلقائياً عند حفظ الإجازة
    public function setEndDateAttribute($value)
    {
        $this->attributes['end_date'] = $value;
        if ($this->start_date && $value) {
            $startDate = Carbon::parse($this->start_date);
            $endDate = Carbon::parse($value);
            // +1 لإدراج يوم البداية في الحساب
            $this->attributes['total_days'] = $startDate->diffInDays($endDate) + 1;
        }
    }

    // Accesor للحصول على اسم نوع الإجازة باللغة الحالية
    public function getLeaveTypeNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->leaveType ? $this->leaveType->{'name_' . $locale} : null;
    }
}
