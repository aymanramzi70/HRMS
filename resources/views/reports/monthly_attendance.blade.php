{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Monthly Attendance Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ __('messages.Generate Monthly Attendance Report') }}</h3>


                    <div class="mb-8 p-6 border rounded-lg shadow-sm">
                        <form method="GET" action="{{ route('reports.monthly_attendance') }}">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="month" :value="__('messages.Month')" />
                                    <select id="month" name="month"
                                        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>
                                        @foreach (range(1, 12) as $m)
                                            <option value="{{ $m }}"
                                                {{ request('month') == $m || ($month == $m && !request('month')) ? 'selected' : '' }}>
                                                {{ __('messages.month_names.' . $m) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('month')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="year" :value="__('messages.Year')" />
                                    <select id="year" name="year"
                                        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>
                                        @foreach (range(\Carbon\Carbon::now()->year - 5, \Carbon\Carbon::now()->year + 5) as $y)
                                            <option value="{{ $y }}"
                                                {{ request('year') == $y || ($year == $y && !request('year')) ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('year')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="employee_id" :value="__('messages.Employee')" />
                                    <select id="employee_id" name="employee_id"
                                        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="">{{ __('messages.All Employees') }}</option>
                                        @foreach ($employees as $emp)
                                            <option value="{{ $emp->id }}"
                                                {{ request('employee_id') == $emp->id || ($employeeId == $emp->id && !request('employee_id')) ? 'selected' : '' }}>
                                                {{ $emp->first_name_en }} {{ $emp->last_name_en }}
                                                ({{ $emp->first_name_ar }} {{ $emp->last_name_ar }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
                                </div>
                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <x-primary-button class="ms-4">
                                    {{ __('messages.Generate Report') }}
                                </x-primary-button>
                                @if (request('month') || request('year') || request('employee_id'))
                                    <a href="{{ route('reports.monthly_attendance') }}"
                                        class="ml-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        {{ __('messages.Clear Filters') }}
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @if (empty($reportData) && (request('month') || request('year')))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.No data available for the selected period or filters.') }}</p>
                    @elseif (empty($reportData))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.Please select month and year to generate report.') }}</p>
                    @else
                        <div class="mb-4 flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-gray-800">
                                {{ __('messages.Report for') }} {{ __('messages.month_names.' . $month) }}
                                {{ $year }}
                            </h4>
                            <div class="flex">
                                <a href="{{ route('reports.monthly_attendance.export', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150 ml-2">
                                    {{ __('messages.Export to Excel') }}
                                </a>
                                <a href="{{ route('reports.monthly_attendance.export.pdf', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150 ml-2">
                                    {{ __('messages.Export to PDF') }}
                                </a>
                            </div>
                        </div>

                        @foreach ($reportData as $data)
                            <div class="mb-8 p-4 border rounded-lg shadow-sm">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                                    {{ __('messages.Employee') }}: {{ $data['employee']->first_name_en }}
                                    {{ $data['employee']->last_name_en }}
                                    ({{ $data['employee']->first_name_ar }} {{ $data['employee']->last_name_ar }})
                                </h4>

                                <div class="overflow-x-auto mb-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Day') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Status') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-in Time') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-out Time') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($data['monthly_attendance'] as $day => $record)
                                                <tr>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $day }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <span
                                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if ($record['status'] == 'present') bg-green-100 text-green-800
                                                            @elseif($record['status'] == 'absent') bg-red-100 text-red-800
                                                            @elseif($record['status'] == 'on_leave') bg-yellow-100 text-yellow-800
                                                            @elseif($record['status'] == 'holiday') bg-blue-100 text-blue-800
                                                            @elseif($record['status'] == 'weekend') bg-gray-100 text-gray-800 @endif">
                                                            {{ __('messages.' . ucfirst($record['status'])) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_in'] ?? '--' }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_out'] ?? '--' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h5 class="text-md font-semibold text-gray-800 mb-2">{{ __('messages.Summary') }}
                                    </h5>
                                    <p class="text-sm text-gray-700">{{ __('messages.Present Days') }}: <span
                                            class="font-bold">{{ $data['summary']['present'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Absent Days') }}: <span
                                            class="font-bold">{{ $data['summary']['absent'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.On Leave Days') }}: <span
                                            class="font-bold">{{ $data['summary']['on_leave'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Holiday Days') }}: <span
                                            class="font-bold">{{ $data['summary']['holiday'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Total Working Days in Month') }}:
                                        <span class="font-bold">{{ $data['summary']['total_working_days'] }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

 --}}


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Monthly Attendance Report') }} ({{ __('messages.month_names.' . $month) }}
            {{ $year }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4 flex justify-between items-center">
                        <a href="{{ route('reports.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('messages.Back to Reports') }}
                        </a>
                        @if (!empty($reportData))
                            <a href="{{ route('reports.monthly_attendance.export', ['month' => $month, 'year' => $year, 'employee_id' => $employeeId]) }}"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150 ml-2">
                                {{ __('messages.Export to Excel') }}
                            </a>
                        @endif
                    </div>

                    @if (empty($reportData))
                        <p class="text-gray-600">{{ __('messages.No data available for this period.') }}</p>
                    @else
                        @foreach ($reportData as $data)
                            <div class="mb-8 p-4 border rounded-lg shadow-sm">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                                    {{ __('messages.Employee') }}: {{ $data['employee']->first_name_en }}
                                    {{ $data['employee']->last_name_en }}
                                    ({{ $data['employee']->first_name_ar }} {{ $data['employee']->last_name_ar }})
                                </h4>

                                <div class="overflow-x-auto mb-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Day') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Status') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-in Time') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-out Time') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($data['monthly_attendance'] as $day => $record)
                                                <tr>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $day }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <span
                                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if ($record['status'] == 'present') bg-green-100 text-green-800
                                                            @elseif($record['status'] == 'absent') bg-red-100 text-red-800
                                                            @elseif($record['status'] == 'on_leave') bg-yellow-100 text-yellow-800
                                                            @elseif($record['status'] == 'holiday') bg-blue-100 text-blue-800
                                                            @elseif($record['status'] == 'weekend') bg-gray-100 text-gray-800 @endif">
                                                            {{ __('messages.' . ucfirst($record['status'])) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_in'] ?? '--' }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_out'] ?? '--' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h5 class="text-md font-semibold text-gray-800 mb-2">{{ __('messages.Summary') }}
                                    </h5>
                                    <p class="text-sm text-gray-700">{{ __('messages.Present Days') }}: <span
                                            class="font-bold">{{ $data['summary']['present'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Absent Days') }}: <span
                                            class="font-bold">{{ $data['summary']['absent'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.On Leave Days') }}: <span
                                            class="font-bold">{{ $data['summary']['on_leave'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Holiday Days') }}: <span
                                            class="font-bold">{{ $data['summary']['holiday'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Total Working Days in Month') }}:
                                        <span class="font-bold">{{ $data['summary']['total_working_days'] }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Monthly Attendance Report') }} ({{ __('messages.month_names.' . $month) }}
            {{ $year }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4 flex justify-between items-center">
                        <a href="{{ route('reports.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('messages.Back to Reports') }}
                        </a>

                    </div>

                    @if (empty($reportData))
                        <p class="text-gray-600">{{ __('messages.No data available for this period.') }}</p>
                    @else
                        @foreach ($reportData as $data)
                            <div class="mb-8 p-4 border rounded-lg shadow-sm">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                                    {{ __('messages.Employee') }}: {{ $data['employee']->first_name_en }}
                                    {{ $data['employee']->last_name_en }}
                                    ({{ $data['employee']->first_name_ar }} {{ $data['employee']->last_name_ar }})
                                </h4>

                                <div class="overflow-x-auto mb-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Day') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Status') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-in Time') }}</th>
                                                <th
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('messages.Check-out Time') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($data['monthly_attendance'] as $day => $record)
                                                <tr>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $day }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <span
                                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if ($record['status'] == 'present') bg-green-100 text-green-800
                                                            @elseif($record['status'] == 'absent') bg-red-100 text-red-800
                                                            @elseif($record['status'] == 'on_leave') bg-yellow-100 text-yellow-800
                                                            @elseif($record['status'] == 'holiday') bg-blue-100 text-blue-800
                                                            @elseif($record['status'] == 'weekend') bg-gray-100 text-gray-800 @endif">
                                                            {{ __('messages.' . ucfirst($record['status'])) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_in'] ?? '--' }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_out'] ?? '--' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h5 class="text-md font-semibold text-gray-800 mb-2">{{ __('messages.Summary') }}
                                    </h5>
                                    <p class="text-sm text-gray-700">{{ __('messages.Present Days') }}: <span
                                            class="font-bold">{{ $data['summary']['present'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Absent Days') }}: <span
                                            class="font-bold">{{ $data['summary']['absent'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.On Leave Days') }}: <span
                                            class="font-bold">{{ $data['summary']['on_leave'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Holiday Days') }}: <span
                                            class="font-bold">{{ $data['summary']['holiday'] }}</span></p>
                                    <p class="text-sm text-gray-700">{{ __('messages.Total Working Days in Month') }}:
                                        <span class="font-bold">{{ $data['summary']['total_working_days'] }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Monthly Attendance Report') }}
            @if (isset($month) && isset($year))
                (<span class="text-indigo-600">{{ __('messages.month_names.' . $month) }} {{ $year }}</span>)
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Success!') }}</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">
                        {{ __('messages.Generate Monthly Attendance Report') }}</h3>

                    {{-- Monthly Attendance Report Filter Form --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the form container --}}
                        <form method="GET" action="{{ route('reports.monthly_attendance') }}">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="month" :value="__('messages.Month')" />
                                    <select id="month" name="month"
                                        class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                        @foreach (range(1, 12) as $m)
                                            <option value="{{ $m }}"
                                                {{ request('month') == $m || (isset($month) && $month == $m && !request('month')) ? 'selected' : '' }}>
                                                {{ __('messages.month_names.' . $m) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('month')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="year" :value="__('messages.Year')" />
                                    <select id="year" name="year"
                                        class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                        @foreach (range(\Carbon\Carbon::now()->year - 5, \Carbon\Carbon::now()->year + 5) as $y)
                                            <option value="{{ $y }}"
                                                {{ request('year') == $y || (isset($year) && $year == $y && !request('year')) ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('year')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="employee_id" :value="__('messages.Employee')" />
                                    <select id="employee_id" name="employee_id"
                                        class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">{{ __('messages.All Employees') }}</option>
                                        @foreach ($employees as $emp)
                                            <option value="{{ $emp->id }}"
                                                {{ request('employee_id') == $emp->id || (isset($employeeId) && $employeeId == $emp->id && !request('employee_id')) ? 'selected' : '' }}>
                                                {{ $emp->first_name_en }} {{ $emp->last_name_en }}
                                                ({{ $emp->first_name_ar }} {{ $emp->last_name_ar }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-end mt-6 space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                    <i class="fas fa-play-circle mr-2"></i> {{ __('messages.Generate Report') }}
                                </x-primary-button>
                                @if (request('month') || request('year') || request('employee_id'))
                                    <a href="{{ route('reports.monthly_attendance') }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if (empty($reportData) && (request('month') || request('year')))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.No data available for the selected period or filters.') }}</p>
                    @elseif (empty($reportData))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.Please select month and year to generate report.') }}</p>
                    @else
                        <div class="mb-6 flex justify-between items-center"> {{-- Adjusted margin-bottom --}}
                            <h4 class="text-2xl font-bold text-gray-800"> {{-- Increased font size --}}
                                {{ __('messages.Report for') }} {{ __('messages.month_names.' . $month) }}
                                {{ $year }}
                            </h4>
                            <div
                                class="flex space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <a href="{{ route('reports.monthly_attendance.export', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-excel mr-2"></i> {{ __('messages.Export to Excel') }}
                                </a>
                                <a href="{{ route('reports.monthly_attendance.export.pdf', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-pdf mr-2"></i> {{ __('messages.Export to PDF') }}
                                </a>
                            </div>
                        </div>

                        @foreach ($reportData as $data)
                            <div class="mb-8 p-6 border rounded-lg shadow-sm bg-white"> {{-- Added bg-white for inner cards --}}
                                <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                    {{-- Increased font size --}}
                                    {{ __('messages.Employee') }}: {{ $data['employee']->first_name_en }}
                                    {{ $data['employee']->last_name_en }}
                                    @if (app()->getLocale() == 'ar')
                                        <span class="text-gray-500 text-base">({{ $data['employee']->first_name_ar }}
                                            {{ $data['employee']->last_name_ar }})</span>
                                    @endif
                                </h4>

                                <div class="overflow-x-auto mb-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-100"> {{-- Lighter background for table header --}}
                                            <tr>
                                                <th
                                                    class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                                    {{ __('messages.Day') }}</th>
                                                <th
                                                    class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                                    {{ __('messages.Status') }}</th>
                                                <th
                                                    class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                                    {{ __('messages.Check-in Time') }}</th>
                                                <th
                                                    class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                                    {{ __('messages.Check-out Time') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($data['monthly_attendance'] as $day => $record)
                                                <tr>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $day }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <span
                                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if ($record['status'] == 'present') bg-green-100 text-green-800
                                                            @elseif($record['status'] == 'absent') bg-red-100 text-red-800
                                                            @elseif($record['status'] == 'on_leave') bg-yellow-100 text-yellow-800
                                                            @elseif($record['status'] == 'holiday') bg-blue-100 text-blue-800
                                                            @elseif($record['status'] == 'weekend') bg-gray-100 text-gray-800 @endif">
                                                            {{ __('messages.' . ucfirst($record['status'])) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_in'] ?? '--' }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record['check_out'] ?? '--' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Summary for the employee --}}
                                <div class="bg-gray-100 p-4 rounded-lg"> {{-- Lighter background for summary --}}
                                    <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ __('messages.Summary') }}
                                    </h5> {{-- Increased font size --}}
                                    <p class="text-base text-gray-700">{{ __('messages.Present Days') }}: <span
                                            class="font-bold">{{ $data['summary']['present'] }}</span></p>
                                    <p class="text-base text-gray-700">{{ __('messages.Absent Days') }}: <span
                                            class="font-bold">{{ $data['summary']['absent'] }}</span></p>
                                    <p class="text-base text-gray-700">{{ __('messages.On Leave Days') }}: <span
                                            class="font-bold">{{ $data['summary']['on_leave'] }}</span></p>
                                    <p class="text-base text-gray-700">{{ __('messages.Holiday Days') }}: <span
                                            class="font-bold">{{ $data['summary']['holiday'] }}</span></p>
                                    <p class="text-base text-gray-700">
                                        {{ __('messages.Total Working Days in Month') }}: <span
                                            class="font-bold">{{ $data['summary']['total_working_days'] }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
