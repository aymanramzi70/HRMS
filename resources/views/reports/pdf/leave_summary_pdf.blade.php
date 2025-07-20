<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

{{-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.Leave Summary Report') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            /* أو أي خط يدعم العربية */
            font-size: 10pt;
            margin: 40px;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }

        h1,
        h2,
        h3,
        h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }

        th {
            background-color: #f2f2f2;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-cancelled {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head> --}}

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.Monthly Attendance Report') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            /* استخدم Cairo كخط افتراضي يدعم العربية */
            font-size: 10pt;
            margin: 40px;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }

        h1,
        h2,
        h3,
        h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
        }

        th {
            background-color: #f2f2f2;
        }

        .summary-box {
            border: 1px solid #eee;
            background-color: #f9f9f9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }

        .summary-box p {
            margin: 5px 0;
        }

        /* Status colors for monthly_attendance_pdf */
        .status-present {
            background-color: #d4edda;
            color: #155724;
        }

        .status-absent {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-on_leave {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-holiday {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-weekend {
            background-color: #e2e3e5;
            color: #383d41;
        }

        /* Status colors for leave_summary_pdf */
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-cancelled {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>

<body>
    <h1>{{ __('messages.Leave Summary Report') }}</h1>

    @if ($leaves->isEmpty())
        <p>{{ __('messages.No data available for this period.') }}</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.Employee Name') }}</th>
                    <th>{{ __('messages.Leave Type') }}</th>
                    <th>{{ __('messages.Dates') }}</th>
                    <th>{{ __('messages.Total Days') }}</th>
                    <th>{{ __('messages.Status') }}</th>
                    <th>{{ __('messages.Requested On') }}</th>
                    <th>{{ __('messages.Approved/Rejected By') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaves as $leave)
                    <tr>
                        <td>
                            {{ $leave->employee->first_name_en }} {{ $leave->employee->last_name_en }}
                            ({{ $leave->employee->first_name_ar }} {{ $leave->employee->last_name_ar }})
                        </td>
                        <td>{{ app()->getLocale() == 'ar' ? $leave->leaveType->name_ar : $leave->leaveType->name_en }}
                        </td>
                        <td>{{ $leave->start_date->format('Y-m-d') }} - {{ $leave->end_date->format('Y-m-d') }}</td>
                        <td>{{ $leave->total_days }}</td>
                        <td class="status-{{ $leave->status }}">
                            {{ __('messages.' . ucfirst($leave->status)) }}
                        </td>
                        <td>{{ $leave->created_at->format('Y-m-d') }}</td>
                        <td>{{ $leave->approver->name ?? __('messages.N/A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
