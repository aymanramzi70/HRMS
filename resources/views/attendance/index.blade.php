<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Attendance Records') }}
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

                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-800">{{ __('messages.Manage Attendance') }}</h3>
                        @can('manage attendance')
                            <a href="{{ route('attendance.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-plus-circle mr-2"></i> {{ __('messages.Add Attendance Record') }}
                            </a>
                        @endcan
                    </div>

                    {{-- Search and Filter Form --}}
                    <form method="GET" action="{{ route('attendance.index') }}"
                        class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the form container --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if (Auth::user()->hasAnyRole(['admin', 'manager'])) {{-- Only show employee filter for admin/manager --}}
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
                            @endif
                            <div>
                                <x-input-label for="date" :value="__('messages.Date')" class="sr-only" />
                                <x-text-input id="date" name="date" type="date"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    value="{{ request('date') }}" />
                            </div>
                            <div
                                class="flex items-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                {{-- Added space-x for buttons --}}
                                <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                    {{-- Changed button color --}}
                                    <i class="fas fa-search mr-2"></i> {{ __('messages.Search') }}
                                </x-primary-button>
                                @if (request('employee_id') || request('date'))
                                    <a href="{{ route('attendance.index') }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        {{-- Changed button color --}}
                                        <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto shadow-md rounded-lg"> {{-- Added shadow and rounded corners to the table container --}}
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100"> {{-- Lighter background for table header --}}
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Employee Name') }}
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Date') }}
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Check-in Time') }}
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Check-out Time') }}
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Status') }}
                                    </th>
                                    <th scope="col"
                                        class="relative px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($attendances as $attendance)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $attendance->employee->first_name_en }}
                                            {{ $attendance->employee->last_name_en }}
                                            <br>
                                            <span
                                                class="text-gray-500 text-xs">({{ $attendance->employee->first_name_ar }}
                                                {{ $attendance->employee->last_name_ar }})</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $attendance->date->format('Y-m-d') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $attendance->check_in_time ?? '--' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $attendance->check_out_time ?? '--' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if ($attendance->status == 'present') bg-green-100 text-green-800
                                                @elseif($attendance->status == 'absent') bg-red-100 text-red-800
                                                @elseif($attendance->status == 'on_leave') bg-yellow-100 text-yellow-800
                                                @elseif($attendance->status == 'holiday') bg-blue-100 text-blue-800
                                                @else bg-gray-200 text-gray-800 @endif">
                                                {{-- Changed default color to gray-200 --}}
                                                {{ __('messages.' . ucfirst($attendance->status)) }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            @can('manage attendance')
                                                <a href="{{ route('attendance.edit', $attendance->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                    {{ __('messages.Edit') }}
                                                </a>
                                                <form action="{{ route('attendance.destroy', $attendance->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this attendance record?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 font-semibold transition duration-150 ease-in-out">
                                                        {{ __('messages.Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            {{ __('messages.No attendance records found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8"> {{-- Increased margin-top for pagination --}}
                        {{ $attendances->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>




{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Attendance Records') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Manage Attendance') }}</h3>
                        <a href="{{ route('attendance.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('messages.Add Attendance Record') }}
                        </a>
                    </div>

<form method="GET" action="{{ route('attendance.index') }}" class="mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <x-input-label for="employee_id" :value="__('Employee')" />
            <select id="employee_id" name="employee_id"
                class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">{{ __('messages.All Employees') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->first_name_en }} {{ $employee->last_name_en }}
                        ({{ $employee->first_name_ar }} {{ $employee->last_name_ar }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="date" :value="__('Date')" />
            <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                value="{{ request('date') }}" />
        </div>
        <div class="flex items-end">
            <x-primary-button class="ml-auto">
                {{ __('messages.Search') }}
            </x-primary-button>
            @if (request('employee_id') || request('date'))
                <a href="{{ route('attendance.index') }}"
                    class="ml-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                    {{ __('messages.Clear Filters') }}
                </a>
            @endif
        </div>
    </div>
</form>

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ __('messages.Employee Name') }}
                </th>
                <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ __('messages.Date') }}
                </th>
                <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ __('messages.Check-in Time') }}
                </th>
                <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ __('messages.Check-out Time') }}
                </th>
                <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ __('messages.Status') }}
                </th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">{{ __('messages.Actions') }}</span>
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($attendances as $attendance)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            {{ $attendance->employee->first_name_en }}
                            {{ $attendance->employee->last_name_en }}
                            <br>
                            <span class="text-gray-500 text-xs">({{ $attendance->employee->first_name_ar }}
                                {{ $attendance->employee->last_name_ar }})</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $attendance->date->format('Y-m-d') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $attendance->check_in_time ?? '--' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            {{ $attendance->check_out_time ?? '--' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if ($attendance->status == 'present') bg-green-100 text-green-800
                                                @elseif($attendance->status == 'absent') bg-red-100 text-red-800
                                                @elseif($attendance->status == 'on_leave') bg-yellow-100 text-yellow-800
                                                @else bg-blue-200 text-blue-800 @endif">
                            {{ __($attendance->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('attendance.edit', $attendance->id) }}"
                            class="text-indigo-600 hover:text-indigo-900 mr-3">
                            {{ __('messages.Edit') }}
                        </a>
                        <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST"
                            class="inline-block"
                            onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this attendance record?') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                {{ __('messages.Delete') }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                        {{ __('messages.No attendance records found.') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $attendances->links() }}
</div>

</div>
</div>
</div>
</div>
</x-app-layout> --}}
