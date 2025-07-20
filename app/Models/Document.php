<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // استيراد BelongsTo
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Document extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'employee_id',
        'name_ar',
        'name_en',
        'file_path',
        'file_type',
        'file_size',
        'description',
    ];

    /**
     * Get the employee that owns the document.
     */
    public function employee(): BelongsTo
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
