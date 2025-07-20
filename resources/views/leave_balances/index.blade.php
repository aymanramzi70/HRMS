<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Leave Balances') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                            <p class="font-bold">{{ __('messages.Success!') }}</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-800">{{ __('messages.Manage Leave Balances') }}</h3>
                        <a href="{{ route('leave_balances.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="fas fa-plus-circle mr-2"></i> {{ __('messages.Add New Leave Balance') }}
                        </a>
                    </div>

                    {{-- Search and Filter Form (Optional, can be uncommented and configured in controller if needed) --}}
                    <form method="GET" action="{{ route('leave_balances.index') }}" class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="employee_id_filter" :value="__('messages.Employee')" class="sr-only"/>
                                <select id="employee_id_filter" name="employee_id" class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('messages.All Employees') }}</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }} {{ $employee->last_name_ar }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="leave_type_id_filter" :value="__('messages.Leave Type')" class="sr-only"/>
                                <select id="leave_type_id_filter" name="leave_type_id" class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('messages.All Types') }}</option>
                                    @foreach($leaveTypes as $leaveType)
                                        <option value="{{ $leaveType->id }}" {{ request('leave_type_id') == $leaveType->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $leaveType->name_ar : $leaveType->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="year_filter" :value="__('messages.Year')" class="sr-only"/>
                                <select id="year_filter" name="year" class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('messages.All Years') }}</option>
                                    @foreach($years as $yearOption)
                                        <option value="{{ $yearOption }}" {{ request('year') == $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end md:col-span-3 space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                    <i class="fas fa-filter mr-2"></i> {{ __('messages.Apply Filters') }}
                                </x-primary-button>
                                @if(request('employee_id') || request('leave_type_id') || request('year'))
                                    <a href="{{ route('leave_balances.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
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
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Employee Name') }}</th>
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Leave Type') }}</th>
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Year') }}</th>
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Total Days') }}</th>
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Used Days') }}</th>
                                    <th scope="col" class="px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-700 uppercase tracking-wider">
                                        {{ __('messages.Available Days') }}</th>
                                    <th scope="col" class="relative px-6 py-3 text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                                        <span class="sr-only">{{ __('messages.Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($leaveBalances as $leaveBalance)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $leaveBalance->employee->first_name_en }} {{ $leaveBalance->employee->last_name_en }}
                                            <br>
                                            <span class="text-gray-500 text-xs">({{ $leaveBalance->employee->first_name_ar }} {{ $leaveBalance->employee->last_name_ar }})</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ app()->getLocale() == 'ar' ? $leaveBalance->leaveType->name_ar : $leaveBalance->leaveType->name_en }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $leaveBalance->year }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($leaveBalance->total_days, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($leaveBalance->used_days, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold @if(($leaveBalance->total_days - $leaveBalance->used_days) < 0) text-red-600 @else text-green-600 @endif">
                                            {{ number_format($leaveBalance->total_days - $leaveBalance->used_days, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                            <a href="{{ route('leave_balances.edit', $leaveBalance->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold transition duration-150 ease-in-out mr-3">
                                                {{ __('messages.Edit') }}
                                            </a>
                                            <form action="{{ route('leave_balances.destroy', $leaveBalance->id) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this leave balance?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold transition duration-150 ease-in-out">
                                                    {{ __('messages.Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                            {{ __('messages.No leave balances found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8"> {{-- Increased margin-top for pagination --}}
                        {{ $leaveBalances->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
