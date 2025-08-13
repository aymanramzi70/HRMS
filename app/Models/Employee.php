<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'department_id',
        'designation_id',
    ];
    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }
    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class);
    }
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
