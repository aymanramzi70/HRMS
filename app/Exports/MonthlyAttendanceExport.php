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
    protected $reportData;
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
        $exportCollection = collect();
        $exportCollection->push([
            '',
            __('messages.Monthly Attendance Report'),
            __('messages.month_names.' . $this->month),
            $this->year,
            '',
            '',
            ''
        ]);
        $exportCollection->push([]);
        foreach ($this->reportData as $data) {
            $exportCollection->push([
                '',
                __('messages.Employee') . ': ' . $data['employee']->first_name_en . ' ' . $data['employee']->last_name_en . ' (' . $data['employee']->first_name_ar . ' ' . $data['employee']->last_name_ar . ')',
                '',
                '',
                '',
                '',
                ''
            ]);
            $exportCollection->push([
                __('messages.Day'),
                __('messages.Status'),
                __('messages.Check-in Time'),
                __('messages.Check-out Time')
            ]);
            foreach ($data['monthly_attendance'] as $day => $record) {
                $exportCollection->push([
                    $day,
                    __('messages.' . ucfirst($record['status'])),
                    $record['check_in'] ?? '--',
                    $record['check_out'] ?? '--'
                ]);
            }
            $exportCollection->push([]);
            $exportCollection->push([
                '',
                __('messages.Summary'),
                '',
                '',
                ''
            ]);
            $exportCollection->push([
                '',
                __('messages.Present Days') . ': ' . $data['summary']['present'],
                __('messages.Absent Days') . ': ' . $data['summary']['absent'],
                __('messages.On Leave Days') . ': ' . $data['summary']['on_leave'],
                __('messages.Holiday Days') . ': ' . $data['summary']['holiday'],
                __('messages.Total Working Days in Month') . ': ' . $data['summary']['total_working_days']
            ]);
            $exportCollection->push([]);
            $exportCollection->push([]);
        }
        return $exportCollection;
    }
    /**
     * @return array
     */
    public function headings(): array
    {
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
        return __('messages.Attendance') . ' ' . __('messages.month_names.' . $this->month) . ' ' . $this->year;
    }
}
