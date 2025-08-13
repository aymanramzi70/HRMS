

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


                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
