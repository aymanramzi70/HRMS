<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class MonthlyAttendanceExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithTitle
{
    protected $month;
    protected $year;
    protected $employeeId;
    protected $reportData; // سنمرر بيانات التقرير الجاهزة إلى هنا

    public function __construct(array $reportData, int $month, int $year)
    {
        $this->reportData = $reportData;
        $this->month = $month;
        $this->year = $year;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // هنا نقوم بتحويل بيانات التقرير التي تم حسابها مسبقاً إلى مجموعة (Collection)
        // بحيث تكون جاهزة للتصدير.
        $exportCollection = collect();

        // إضافة صفوف ملخص التقرير في البداية
        $exportCollection->push([
            '', // عمود فارغ للمحاذاة
            __('messages.Monthly Attendance Report'),
            __('messages.month_names.' . $this->month),
            $this->year,
            '',
            '',
            '' // أعمدة فارغة
        ]);
        $exportCollection->push([]); // صف فارغ للفصل

        foreach ($this->reportData as $data) {
            // إضافة صف لاسم الموظف
            $exportCollection->push([
                '', // عمود فارغ
                __('messages.Employee') . ': ' . $data['employee']->first_name_en . ' ' . $data['employee']->last_name_en . ' (' . $data['employee']->first_name_ar . ' ' . $data['employee']->last_name_ar . ')',
                '',
                '',
                '',
                '',
                '' // أعمدة فارغة
            ]);

            // إضافة صفوف رأس الجدول اليومي
            $exportCollection->push([
                __('messages.Day'),
                __('messages.Status'),
                __('messages.Check-in Time'),
                __('messages.Check-out Time')
            ]);

            // إضافة بيانات الحضور اليومية
            foreach ($data['monthly_attendance'] as $day => $record) {
                $exportCollection->push([
                    $day,
                    __('messages.' . ucfirst($record['status'])),
                    $record['check_in'] ?? '--',
                    $record['check_out'] ?? '--'
                ]);
            }
            $exportCollection->push([]); // صف فارغ للفصل بين الموظفين

            // إضافة صفوف الملخص
            $exportCollection->push([
                '', // عمود فارغ
                __('messages.Summary'),
                '',
                '',
                '' // أعمدة فارغة
            ]);
            $exportCollection->push([
                '', // عمود فارغ
                __('messages.Present Days') . ': ' . $data['summary']['present'],
                __('messages.Absent Days') . ': ' . $data['summary']['absent'],
                __('messages.On Leave Days') . ': ' . $data['summary']['on_leave'],
                __('messages.Holiday Days') . ': ' . $data['summary']['holiday'],
                __('messages.Total Working Days in Month') . ': ' . $data['summary']['total_working_days']
            ]);
            $exportCollection->push([]); // صف فارغ بعد كل موظف
            $exportCollection->push([]); // صف فارغ إضافي للفصل الواضح
        }

        return $exportCollection;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // بما أننا نضع العناوين داخل الـ collection نفسها لتنسيق أفضل،
        // يمكننا إرجاع مصفوفة فارغة هنا أو عناوين عامة جداً.
        // سنتركها فارغة لأن العناوين ديناميكية داخل الـ collection.
        return [];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        // بما أننا نقوم ببناء الصفوف بالكامل في collection()،
        // فإن map() يمكن أن يعيد الصف كما هو.
        return $row;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return __('messages.Attendance') . ' ' . __('messages.month_names.' . $this->month) . ' ' . $this->year;
    }
}
