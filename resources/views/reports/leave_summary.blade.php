<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Leave Summary Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Generate Leave Summary Report') }}
                    </h3>

                    {{-- Leave Summary Report Filter Form --}}
                    @can('view leave summary report')
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the form container --}}
                            <form method="GET" action="{{ route('reports.leave_summary') }}">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <x-input-label for="employee_id" :value="__('messages.Employee')" class="sr-only" />
                                        <select id="employee_id" name="employee_id"
                                            class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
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
                                        <x-input-label for="leave_type_id" :value="__('messages.Leave Type')" class="sr-only" />
                                        <select id="leave_type_id" name="leave_type_id"
                                            class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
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
                                        <x-input-label for="status" :value="__('messages.Status')" class="sr-only" />
                                        <select id="status" name="status"
                                            class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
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
                                        <x-input-label for="start_date" :value="__('messages.Start Date')" class="sr-only" />
                                        <x-text-input id="start_date" name="start_date" type="date"
                                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                            value="{{ request('start_date') }}" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('messages.End Date')" class="sr-only" />
                                        <x-text-input id="end_date" name="end_date" type="date"
                                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                            value="{{ request('end_date') }}" />
                                    </div>
                                </div>
                                <div
                                    class="flex items-center justify-end mt-6 space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                    <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                        <i class="fas fa-play-circle mr-2"></i> {{ __('messages.Generate Report') }}
                                    </x-primary-button>
                                    @if (request('employee_id') ||
                                            request('leave_type_id') ||
                                            request('status') ||
                                            request('start_date') ||
                                            request('end_date'))
                                        <a href="{{ route('reports.leave_summary') }}"
                                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                            <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @endcan

                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    @if (isset($leaves) && $leaves->isEmpty())
                        <p class="text-gray-600 text-center">{{ __('messages.No data available for this period.') }}
                        </p>
                    @elseif (isset($leaves))
                        <div class="mb-6 flex justify-between items-center"> {{-- Adjusted margin-bottom --}}
                            <h4 class="text-2xl font-bold text-gray-800"> {{-- Increased font size --}}
                                {{ __('messages.Report Details') }}
                            </h4>
                            <div
                                class="flex space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <a href="{{ route('reports.leave_summary.export', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-excel mr-2"></i> {{ __('messages.Export to Excel') }}
                                </a>
                                <a href="{{ route('reports.leave_summary.export.pdf', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-pdf mr-2"></i> {{ __('messages.Export to PDF') }}
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto shadow-md rounded-lg"> {{-- Added shadow and rounded corners to the table container --}}
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100"> {{-- Lighter background for table header --}}
                                    <tr>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Employee Name') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Leave Type') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Dates') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Total Days') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Status') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Requested On') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                            {{ __('messages.Approved/Rejected By') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($leaves as $leave)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $leave->employee->first_name_en }}
                                                {{ $leave->employee->last_name_en }}
                                                <br>
                                                <span
                                                    class="text-gray-500 text-xs">({{ $leave->employee->first_name_ar }}
                                                    {{ $leave->employee->last_name_ar }})</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->leave_type_name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->start_date->format('Y-m-d') }} -
                                                {{ $leave->end_date->format('Y-m-d') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->total_days }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span
                                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if ($leave->status == 'approved') bg-green-100 text-green-800
                                                    @elseif($leave->status == 'rejected') bg-red-100 text-red-800
                                                    @elseif($leave->status == 'cancelled') bg-gray-100 text-gray-800
                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                                    {{ __('messages.' . ucfirst($leave->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->created_at->format('Y-m-d') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->approver->name ?? __('messages.N/A') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $leaves->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Leave Summary Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('messages.Generate Leave Summary Report') }}
                    </h3>

                    @can('view leave summary report')
                        <div class="mb-8 p-6 border rounded-lg shadow-sm">
                            <form method="GET" action="{{ route('reports.leave_summary') }}">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                                    </div>
                                    <div>
                                        <x-input-label for="leave_type_id" :value="__('messages.Leave Type')" />
                                        <select id="leave_type_id" name="leave_type_id"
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
                                        <x-input-label for="status" :value="__('messages.Status')" />
                                        <select id="status" name="status"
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
                                        <x-input-label for="start_date" :value="__('messages.Start Date')" />
                                        <x-text-input id="start_date" name="start_date" type="date"
                                            class="mt-1 block w-full" value="{{ request('start_date') }}" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('messages.End Date')" />
                                        <x-text-input id="end_date" name="end_date" type="date"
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

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @if (isset($leaves) && $leaves->isEmpty())
                        <p class="text-gray-600">{{ __('messages.No data available for this period.') }}</p>
                    @elseif (isset($leaves))
                        <div class="mb-4 flex justify-between items-center">
                            <a href="{{ route('reports.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('messages.Back to Reports') }}
                            </a>
                            <div class="flex">
                                <a href="{{ route('reports.leave_summary.export', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150 ml-2">
                                    {{ __('messages.Export to Excel') }}
                                </a>
                                <a href="{{ route('reports.leave_summary.export.pdf', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150 ml-2">
                                    {{ __('messages.Export to PDF') }}
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Employee Name') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Leave Type') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Dates') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Total Days') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Status') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Requested On') }}</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('messages.Approved/Rejected By') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($leaves as $leave)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $leave->employee->first_name_en }}
                                                {{ $leave->employee->last_name_en }}
                                                <br>
                                                <span
                                                    class="text-gray-500 text-xs">({{ $leave->employee->first_name_ar }}
                                                    {{ $leave->employee->last_name_ar }})</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->leave_type_name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->start_date->format('Y-m-d') }} -
                                                {{ $leave->end_date->format('Y-m-d') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->total_days }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if ($leave->status == 'approved') bg-green-100 text-green-800
                                                    @elseif($leave->status == 'rejected') bg-red-100 text-red-800
                                                    @elseif($leave->status == 'cancelled') bg-gray-100 text-gray-800
                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                                    {{ __('messages.' . ucfirst($leave->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->created_at->format('Y-m-d') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $leave->approver->name ?? __('messages.N/A') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $leaves->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
