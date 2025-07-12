<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // استيراد BelongsTo

class Document extends Model
{
    use HasFactory;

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
}
