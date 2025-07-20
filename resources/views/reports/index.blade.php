{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('messages.Generate Report') }}</h3>

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @can('view monthly attendance report')
                        <div class="mb-8 p-6 border rounded-lg shadow-sm">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">
                                {{ __('messages.Monthly Attendance Report') }}</h4>
                            <form method="GET" action="{{ route('reports.monthly_attendance') }}">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="month" :value="__('messages.Month')" />
                                        <select id="month" name="month"
                                            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                            @foreach (range(1, 12) as $m)
                                                <option value="{{ $m }}"
                                                    {{ request('month') == $m || (\Carbon\Carbon::now()->month == $m && !request('month')) ? 'selected' : '' }}>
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
                                                    {{ request('year') == $y || (\Carbon\Carbon::now()->year == $y && !request('year')) ? 'selected' : '' }}>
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
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}"
                                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->first_name_en }} {{ $employee->last_name_en }}
                                                    ({{ $employee->first_name_ar }} {{ $employee->last_name_ar }})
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
                                </div>
                            </form>
                        </div>
                    @endcan

                    @can('view leave summary report')
                        <div class="mb-8 p-6 border rounded-lg shadow-sm">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">{{ __('messages.Leave Summary Report') }}
                            </h4>
                            <form method="GET" action="{{ route('reports.leave_summary') }}">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <x-input-label for="employee_id_ls" :value="__('messages.Employee')" />
                                        <select id="employee_id_ls" name="employee_id"
                                            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="">{{ __('messages.All Employees') }}</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}"
                                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->first_name_en }} {{ $employee->last_name_en }}
                                                    ({{ $employee->first_name_ar }} {{ $employee->last_name_ar }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="leave_type_id_ls" :value="__('messages.Leave Type')" />
                                        <select id="leave_type_id_ls" name="leave_type_id"
                                            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="">{{ __('messages.All Types') }}</option>
                                            @foreach ($leaveTypes as $leaveType)
                                                <option value="{{ $leaveType->id }}"
                                                    {{ request('leave_type_id') == $leaveType->id ? 'selected' : '' }}>
                                                    {{ app()->getLocale() == 'ar' ? $leaveType->name_ar : $leaveType->name_en }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="status_ls" :value="__('messages.Status')" />
                                        <select id="status_ls" name="status"
                                            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                                                {{ __('messages.All Statuses') }}</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                                {{ __('messages.Pending') }}</option>
                                            <option value="approved"
                                                {{ request('status') == 'approved' ? 'selected' : '' }}>
                                                {{ __('messages.Approved') }}</option>
                                            <option value="rejected"
                                                {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                                {{ __('messages.Rejected') }}</option>
                                            <option value="cancelled"
                                                {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                                {{ __('messages.Cancelled') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="start_date_ls" :value="__('messages.Start Date')" />
                                        <x-text-input id="start_date_ls" name="start_date" type="date"
                                            class="mt-1 block w-full" value="{{ request('start_date') }}" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date_ls" :value="__('messages.End Date')" />
                                        <x-text-input id="end_date_ls" name="end_date" type="date"
                                            class="mt-1 block w-full" value="{{ request('end_date') }}" />
                                    </div>
                                </div>
                                <div class="flex items-center justify-end mt-4">
                                    <x-primary-button class="ms-4">
                                        {{ __('messages.Generate Report') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    @endcan

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('messages.Available Reports') }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @can('view monthly attendance report')
                            <a href="{{ route('reports.monthly_attendance', ['month' => now()->month, 'year' => now()->year]) }}"
                                class="block p-6 bg-blue-50 rounded-lg shadow-md hover:bg-blue-100 transition duration-150 ease-in-out">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-full bg-blue-500 text-white mr-4">
                                        <i class="fas fa-calendar-check fa-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-semibold text-gray-800">
                                        {{ __('messages.Monthly Attendance Report') }}</h4>
                                </div>
                                <p class="text-gray-600">
                                    {{ __('messages.View detailed monthly attendance records for employees.') }}</p>
                            </a>
                        @endcan

                        @can('view leave summary report')
                            <a href="{{ route('reports.leave_summary') }}"
                                class="block p-6 bg-green-50 rounded-lg shadow-md hover:bg-green-100 transition duration-150 ease-in-out">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-full bg-green-500 text-white mr-4">
                                        <i class="fas fa-umbrella-beach fa-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-semibold text-gray-800">
                                        {{ __('messages.Leave Summary Report') }}</h4>
                                </div>
                                <p class="text-gray-600">
                                    {{ __('messages.Summarize leave requests by employee, type, and status.') }}</p>
                            </a>
                        @endcan


                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('messages.Available Reports') }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {{-- Monthly Attendance Report Card --}}
                        @can('view monthly attendance report')
                            <a href="{{ route('reports.monthly_attendance', ['month' => now()->month, 'year' => now()->year]) }}"
                                class="block p-6 bg-blue-50 rounded-lg shadow-md hover:bg-blue-100 transition duration-150 ease-in-out">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-full bg-blue-500 text-white mr-4">
                                        <i class="fas fa-calendar-check fa-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-semibold text-gray-800">
                                        {{ __('messages.Monthly Attendance Report') }}</h4>
                                </div>
                                <p class="text-gray-600">
                                    {{ __('messages.View detailed monthly attendance records for employees.') }}</p>
                            </a>
                        @endcan

                        {{-- Leave Summary Report Card --}}
                        @can('view leave summary report')
                            <a href="{{ route('reports.leave_summary', ['month' => now()->month, 'year' => now()->year]) }}"
                                class="block p-6 bg-green-50 rounded-lg shadow-md hover:bg-green-100 transition duration-150 ease-in-out">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-full bg-green-500 text-white mr-4">
                                        <i class="fas fa-umbrella-beach fa-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-semibold text-gray-800">
                                        {{ __('messages.Leave Summary Report') }}</h4>
                                </div>
                                <p class="text-gray-600">
                                    {{ __('messages.Summarize leave requests by employee, type, and status.') }}</p>
                            </a>
                        @endcan

                        {{-- Daily Attendance by Department Report Card (جديد) --}}
                        @can('view daily attendance report')
                            <a href="{{ route('reports.daily_attendance_by_department', ['date' => now()->format('Y-m-d')]) }}"
                                class="block p-6 bg-purple-50 rounded-lg shadow-md hover:bg-purple-100 transition duration-150 ease-in-out">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-full bg-purple-500 text-white mr-4">
                                        <i class="fas fa-clipboard-list fa-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-semibold text-gray-800">
                                        {{ __('messages.Daily Attendance Report') }}</h4>
                                </div>
                                <p class="text-gray-600">{{ __('messages.View daily attendance by department.') }}</p>
                            </a>
                        @endcan

                        {{-- Add more report cards here --}}

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
