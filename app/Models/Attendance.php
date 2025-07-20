<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in_time',
        'check_out_time',
        'status',
    ];

    protected $casts = [
        'date' => 'date', // لتحويل التاريخ تلقائياً إلى كائن Carbon
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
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

// class Attendance extends Model
// {
//     //
// }
