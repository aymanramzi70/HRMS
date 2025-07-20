<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class DailyAttendanceByDepartmentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithTitle
{
    protected $reportData;
    protected $overallSummary;
    protected $selectedDate;

    public function __construct(array $reportData, array $overallSummary, Carbon $selectedDate)
    {
        $this->reportData = $reportData;
        $this->overallSummary = $overallSummary;
        $this->selectedDate = $selectedDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $exportCollection = collect();

        // Report Title
        $exportCollection->push([
            '', // Empty cell for alignment
            __('messages.Daily Attendance Report'),
            __('messages.Report for') . ': ' . $this->selectedDate->format('Y-m-d'),
        ]);
        $exportCollection->push([]); // Empty row for spacing

        // Overall Summary
        $exportCollection->push([
            '', // Empty cell
            __('messages.Overall Summary'),
        ]);
        $exportCollection->push([
            __('messages.Total Present') . ': ' . $this->overallSummary['total_present'],
            __('messages.Total Absent') . ': ' . $this->overallSummary['total_absent'],
            __('messages.Total On Leave') . ': ' . $this->overallSummary['total_on_leave'],
            __('messages.Total Holiday') . ': ' . $this->overallSummary['total_holiday'],
        ]);
        $exportCollection->push([]); // Empty row
        $exportCollection->push([]); // Empty row for spacing

        // Department-wise Breakdown
        foreach ($this->reportData as $departmentData) {
            $exportCollection->push([
                '', // Empty cell
                __('messages.Department') . ': ' . (app()->getLocale() == 'ar' ? $departmentData['department']->name_ar : $departmentData['department']->name_en),
            ]);
            $exportCollection->push([]); // Empty row

            // Table Headers for department employees
            $exportCollection->push([
                __('messages.Employee Name'),
                __('messages.Status'),
                __('messages.Check-in Time'),
                __('messages.Check-out Time'),
            ]);

            // Employee Records
            foreach ($departmentData['employees'] as $employeeRecord) {
                $exportCollection->push([
                    $employeeRecord['employee']->first_name_en . ' ' . $employeeRecord['employee']->last_name_en . ' (' . $employeeRecord['employee']->first_name_ar . ' ' . $employeeRecord['employee']->last_name_ar . ')',
                    __('messages.' . ucfirst($employeeRecord['status'])),
                    $employeeRecord['check_in'] ?? '--',
                    $employeeRecord['check_out'] ?? '--',
                ]);
            }
            $exportCollection->push([]); // Empty row after each department
            $exportCollection->push([]); // Extra empty row for spacing
        }

        return $exportCollection;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Headings are included in the collection for better formatting
        return [];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return $row;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return __('messages.Daily Attendance Report') . ' - ' . $this->selectedDate->format('Y-m-d');
    }
}
