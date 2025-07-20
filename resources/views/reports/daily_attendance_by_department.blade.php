<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Daily Attendance Report') }} @if (isset($selectedDate))
                ({{ $selectedDate->format('Y-m-d') }})
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">
                        {{ __('messages.Generate Daily Attendance Report') }}</h3>

                    {{-- Filter Form for Daily Attendance Report --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <form method="GET" action="{{ route('reports.daily_attendance_by_department') }}">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="date" :value="__('messages.Date')" />
                                    <x-text-input id="date" name="date" type="date"
                                        class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        value="{{ request('date') ?? \Carbon\Carbon::now()->format('Y-m-d') }}"
                                        required />
                                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                                </div>
                                <div
                                    class="flex items-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                    <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                        <i class="fas fa-play-circle mr-2"></i> {{ __('messages.Generate Report') }}
                                    </x-primary-button>
                                    @if (request('date'))
                                        <a href="{{ route('reports.daily_attendance_by_department') }}"
                                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                            <i class="fas fa-redo mr-2"></i> {{ __('messages.Clear Filters') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    @if (empty($reportData) && request('date'))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.No data available for the selected date or filters.') }}</p>
                    @elseif (empty($reportData))
                        <p class="text-gray-600 text-center">
                            {{ __('messages.Please select a date to generate report.') }}</p>
                    @else
                        <div class="mb-6 flex justify-between items-center">
                            <h4 class="text-2xl font-bold text-gray-800">
                                {{ __('messages.Report for') }} {{ $selectedDate->format('Y-m-d') }}
                            </h4>
                            <div
                                class="flex space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <a href="{{ route('reports.daily_attendance_by_department.export', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-excel mr-2"></i> {{ __('messages.Export to Excel') }}
                                </a>
                                <a href="{{ route('reports.daily_attendance_by_department.export.pdf', request()->query()) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-file-pdf mr-2"></i> {{ __('messages.Export to PDF') }}
                                </a>
                            </div>
                        </div>

                        {{-- Overall Summary --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-100">
                            <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                {{ __('messages.Overall Summary') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-gray-700">
                                <p><strong>{{ __('messages.Total Present') }}:</strong> <span
                                        class="font-bold">{{ $overallSummary['total_present'] }}</span></p>
                                <p><strong>{{ __('messages.Total Absent') }}:</strong> <span
                                        class="font-bold">{{ $overallSummary['total_absent'] }}</span></p>
                                <p><strong>{{ __('messages.Total On Leave') }}:</strong> <span
                                        class="font-bold">{{ $overallSummary['total_on_leave'] }}</span></p>
                                <p><strong>{{ __('messages.Total Holiday') }}:</strong> <span
                                        class="font-bold">{{ $overallSummary['total_holiday'] }}</span></p>
                            </div>
                        </div>

                        {{-- Department-wise Breakdown --}}
                        @foreach ($reportData as $departmentData)
                            <div class="mb-8 p-6 border rounded-lg shadow-sm bg-white">
                                <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                    {{ __('messages.Department') }}:
                                    {{ app()->getLocale() == 'ar' ? $departmentData['department']->name_ar : $departmentData['department']->name_en }}
                                </h4>

                                <div class="overflow-x-auto mb-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                                    {{ __('messages.Employee Name') }}</th>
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
                                            @foreach ($departmentData['employees'] as $employeeRecord)
                                                <tr>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $employeeRecord['employee']->first_name_en }}
                                                        {{ $employeeRecord['employee']->last_name_en }}
                                                        @if (app()->getLocale() == 'ar')
                                                            <br><span
                                                                class="text-gray-500 text-xs">({{ $employeeRecord['employee']->first_name_ar }}
                                                                {{ $employeeRecord['employee']->last_name_ar }})</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <span
                                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            @if ($employeeRecord['status'] == 'present') bg-green-100 text-green-800
                                                            @elseif($employeeRecord['status'] == 'absent') bg-red-100 text-red-800
                                                            @elseif($employeeRecord['status'] == 'on_leave') bg-yellow-100 text-yellow-800
                                                            @elseif($employeeRecord['status'] == 'holiday') bg-blue-100 text-blue-800
                                                            @elseif($employeeRecord['status'] == 'weekend') bg-gray-100 text-gray-800 @endif">
                                                            {{ __('messages.' . ucfirst($employeeRecord['status'])) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $employeeRecord['check_in'] ?? '--' }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $employeeRecord['check_out'] ?? '--' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
