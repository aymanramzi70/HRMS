{{-- <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"> --}}

{{-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.Monthly Attendance Report') }}</title>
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
</head> --}}

{{-- <head>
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
</head> --}}

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> <!-- مهم جداً لـ Dompdf -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.Monthly Attendance Report') }}</title> <!-- أو Leave Summary Report حسب الملف -->

    <!-- تضمين خط Cairo من Google Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet"> --}}

    <style>
        /* تعريف الخطوط المضمنة لـ Dompdf */
        @font-face {
            font-family: 'Cairo';

            src: local('Cairo'), local('cairo'), url('{{ storage_path('fonts/Cairo-Regular.ttf') }}') format('truetype');
            /* تأكد من المسار الصحيح بعد التثبيت */
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Cairo';
            src: src: local('Cairo'), local('cairo'), url('{{ storage_path('fonts/Cairo-Bold.ttf') }}') format('truetype');
            /* تأكد من المسار الصحيح بعد التثبيت */
            font-weight: bold;
            font-style: normal;
        }

        body {
            font-family: 'Cairo', 'cairo';
            /* استخدم Cairo كخط افتراضي يدعم العربية */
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


<body dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <h1>{{ __('messages.Monthly Attendance Report') }}</h1>
    <h2>{{ __('messages.Month') }}: {{ __('messages.month_names.' . $month) }} {{ __('messages.Year') }}:
        {{ $year }}</h2>

    @if (empty($reportData))
        <p>{{ __('messages.No data available for this period.') }}</p>
    @else
        @foreach ($reportData as $data)
            <h3>{{ __('messages.Employee') }}: {{ $data['employee']->first_name_en }}
                {{ $data['employee']->last_name_en }} ({{ $data['employee']->first_name_ar }}
                {{ $data['employee']->last_name_ar }})</h3>

            <table>
                <thead>
                    <tr>
                        <th>{{ __('messages.Day') }}</th>
                        <th>{{ __('messages.Status') }}</th>
                        <th>{{ __('messages.Check-in Time') }}</th>
                        <th>{{ __('messages.Check-out Time') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['monthly_attendance'] as $day => $record)
                        <tr>
                            <td>{{ $day }}</td>
                            <td class="status-{{ $record['status'] }}">
                                {{ __('messages.' . ucfirst($record['status'])) }}
                            </td>
                            <td>{{ $record['check_in'] ?? '--' }}</td>
                            <td>{{ $record['check_out'] ?? '--' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary-box">
                <h4>{{ __('messages.Summary') }}</h4>
                <p>{{ __('messages.Present Days') }}: <strong>{{ $data['summary']['present'] }}</strong></p>
                <p>{{ __('messages.Absent Days') }}: <strong>{{ $data['summary']['absent'] }}</strong></p>
                <p>{{ __('messages.On Leave Days') }}: <strong>{{ $data['summary']['on_leave'] }}</strong></p>
                <p>{{ __('messages.Holiday Days') }}: <strong>{{ $data['summary']['holiday'] }}</strong></p>
                <p>{{ __('messages.Total Working Days in Month') }}:
                    <strong>{{ $data['summary']['total_working_days'] }}</strong>
                </p>
            </div>
            <br>
        @endforeach
    @endif
</body>

</html>
