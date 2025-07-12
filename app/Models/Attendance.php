<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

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
}
// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Attendance extends Model
// {
//     //
// }
