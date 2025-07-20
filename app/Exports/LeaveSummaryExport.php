<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Collection; // استيراد Collection
use App\Models\Leave;
use Carbon\Carbon;

class LeaveSummaryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithTitle
{
    protected $leaves;

    public function __construct(Collection $leaves)
    {
        $this->leaves = $leaves;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->leaves;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            __('messages.ID'),
            __('messages.Employee Name'),
            __('messages.Leave Type'),
            __('messages.Start Date'),
            __('messages.End Date'),
            __('messages.Total Days'),
            __('messages.Reason'),
            __('messages.Status'),
            __('messages.Approved/Rejected By'),
            __('messages.Rejection Reason'),
            __('messages.Requested On'),
        ];
    }

    /**
     * @param Leave $leave
     * @return array
     */
    public function map($leave): array
    {
        return [
            $leave->id,
            $leave->employee->first_name_en . ' ' . $leave->employee->last_name_en . ' (' . $leave->employee->first_name_ar . ' ' . $leave->employee->last_name_ar . ')',
            app()->getLocale() == 'ar' ? $leave->leaveType->name_ar : $leave->leaveType->name_en,
            $leave->start_date->format('Y-m-d'),
            $leave->end_date->format('Y-m-d'),
            $leave->total_days,
            $leave->reason,
            __('messages.' . ucfirst($leave->status)),
            $leave->approver->name ?? __('messages.N/A'),
            $leave->rejection_reason ?? '',
            $leave->created_at->format('Y-m-d H:i'),
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return __('messages.Leave Summary Report');
    }
}
use App\Models\User; // استيراد نموذج المستخدم
use Spatie\Permission\Models\Role; // استيراد نموذج الدور من Spatie
