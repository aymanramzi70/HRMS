<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.Daily Attendance Report') }}</title>

    <style>
        /* تعريف الخطوط المضمنة لـ Dompdf (إذا تم تثبيتها بـ dompdf:install-font) */
        @font-face {
            font-family: 'Amiri';
            src: url('{{ public_path('fonts/Amiri-Regular.ttf') }}') format('truetype');
            /* تأكد من المسار الصحيح */
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Amiri';
            src: url('{{ public_path('fonts/Amiri-Bold.ttf') }}') format('truetype');
            /* تأكد من المسار الصحيح */
            font-weight: bold;
            font-style: normal;
        }

        body {
            font-family: 'Amiri', sans-serif;
            /* استخدم Amiri كخط افتراضي يدعم العربية */
            font-size: 10pt;
            margin: 40px;
            direction: rtl !important;
            /* فرض الاتجاه من اليمين لليسار */
            text-align: right !important;
            /* فرض المحاذاة لليمين */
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
            text-align: right;
            /* المحاذاة لليمين داخل الجداول */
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

        /* Status colors */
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
    </style>
</head>

<body dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <h1>{{ __('messages.Daily Attendance Report') }}</h1>
    <h2>{{ __('messages.Report for') }}: {{ $selectedDate->format('Y-m-d') }}</h2>

    <div class="summary-box">
        <h3>{{ __('messages.Overall Summary') }}</h3>
        <p>{{ __('messages.Total Present') }}: <strong>{{ $overallSummary['total_present'] }}</strong></p>
        <p>{{ __('messages.Total Absent') }}: <strong>{{ $overallSummary['total_absent'] }}</strong></p>
        <p>{{ __('messages.Total On Leave') }}: <strong>{{ $overallSummary['total_on_leave'] }}</strong></p>
        <p>{{ __('messages.Total Holiday') }}: <strong>{{ $overallSummary['total_holiday'] }}</strong></p>
    </div>
    <br>

    @if (empty($reportData))
        <p>{{ __('messages.No data available for the selected date or filters.') }}</p>
    @else
        @foreach ($reportData as $departmentData)
            <h3>{{ __('messages.Department') }}:
                {{ app()->getLocale() == 'ar' ? $departmentData['department']->name_ar : $departmentData['department']->name_en }}
            </h3>

            <table>
                <thead>
                    <tr>
                        <th>{{ __('messages.Employee Name') }}</th>
                        <th>{{ __('messages.Status') }}</th>
                        <th>{{ __('messages.Check-in Time') }}</th>
                        <th>{{ __('messages.Check-out Time') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departmentData['employees'] as $employeeRecord)
                        <tr>
                            <td>
                                {{ $employeeRecord['employee']->first_name_en }}
                                {{ $employeeRecord['employee']->last_name_en }}
                                ({{ $employeeRecord['employee']->first_name_ar }}
                                {{ $employeeRecord['employee']->last_name_ar }})
                            </td>
                            <td class="status-{{ $employeeRecord['status'] }}">
                                {{ __('messages.' . ucfirst($employeeRecord['status'])) }}
                            </td>
                            <td>{{ $employeeRecord['check_in'] ?? '--' }}</td>
                            <td>{{ $employeeRecord['check_out'] ?? '--' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
        @endforeach
    @endif
</body>

</html>
