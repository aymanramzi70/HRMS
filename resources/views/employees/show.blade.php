<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee Details') }}: <span class="text-indigo-600">{{ $employee->first_name_en }}
                {{ $employee->last_name_en }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 text-gray-900">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">{{ __('messages.Employee Profile') }}
                    </h3> {{-- Added a main title for the profile --}}

                    {{-- Personal Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Personal Information') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Name (AR)') }}:</strong> {{ $employee->first_name_ar }}
                                {{ $employee->last_name_ar }}</p>
                            <p><strong>{{ __('messages.Name (EN)') }}:</strong> {{ $employee->first_name_en }}
                                {{ $employee->last_name_en }}</p>
                            <p><strong>{{ __('messages.Email') }}:</strong> {{ $employee->email }}</p>
                            <p><strong>{{ __('messages.Phone Number') }}:</strong>
                                {{ $employee->phone_number ?? __('messages.N/A') }}</p>
                            <p><strong>{{ __('messages.Address') }}:</strong>
                                {{ $employee->address ?? __('messages.N/A') }}</p>
                            <p><strong>{{ __('messages.Date of Birth') }}:</strong>
                                {{ $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : __('messages.N/A') }}
                            </p>
                        </div>
                    </div>

                    {{-- Employment Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Employment Information') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Hire Date') }}:</strong>
                                {{ $employee->hire_date ? $employee->hire_date->format('Y-m-d') : __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Job Title') }}:</strong>
                                {{ app()->getLocale() == 'ar' ? $employee->designation->name_ar ?? __('messages.N/A') : $employee->designation->name_en ?? __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Department') }}:</strong>
                                {{ app()->getLocale() == 'ar' ? $employee->department->name_ar ?? __('messages.N/A') : $employee->department->name_en ?? __('messages.N/A') }}
                            </p>
                            <p><strong>{{ __('messages.Status') }}:</strong>
                                <span
                                    class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if ($employee->status == 'active') bg-green-100 text-green-800
                                    @elseif($employee->status == 'on_leave') bg-blue-100 text-blue-800
                                    @elseif($employee->status == 'terminated') bg-red-100 text-red-800
                                    @elseif($employee->status == 'resigned') bg-gray-100 text-gray-800 @endif">
                                    {{ __('messages.' . ucfirst($employee->status)) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @if ($employee->leaveBalances->isNotEmpty())
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                {{ __('messages.Leave Balances') }} ({{ \Carbon\Carbon::now()->year }})</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                                @foreach ($employee->leaveBalances as $balance)
                                    <p><strong>{{ app()->getLocale() == 'ar' ? $balance->leaveType->name_ar : $balance->leaveType->name_en }}:</strong>
                                        {{ number_format($balance->used_days, 2) }} {{ __('messages.Used Days') }} /
                                        {{ number_format($balance->total_days, 2) }} {{ __('messages.Total Days') }}
                                        (<span
                                            class="font-bold @if ($balance->total_days - $balance->used_days < 0) text-red-600 @else text-green-600 @endif">
                                            {{ number_format($balance->total_days - $balance->used_days, 2) }}
                                            {{ __('messages.Available Days') }}
                                        </span>)
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- User Account Information (if linked) --}}
                    @if ($employee->user)
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                {{ __('messages.User Account Information') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                                <p><strong>{{ __('messages.User Name') }}:</strong> {{ $employee->user->name }}</p>
                                <p><strong>{{ __('messages.User Account Email') }}:</strong>
                                    {{ $employee->user->email }}</p>
                                <p><strong>{{ __('messages.Roles') }}:</strong>
                                    @forelse($employee->user->getRoleNames() as $role)
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 mr-2 mb-1">
                                            {{ $role }}
                                        </span>
                                    @empty
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ __('messages.No Role') }}
                                        </span>
                                    @endforelse
                                </p>
                            </div>
                        </div>
                    @endif

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        @can('edit employee')
                            <a href="{{ route('employees.edit', $employee->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-edit mr-2"></i> {{ __('messages.Edit Employee') }}
                            </a>
                        @endcan
                        <a href="{{ route('employees.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>



{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee Details') }}:
            {{ app()->getLocale() == 'ar' ? $employee->first_name_ar : $employee->first_name_en }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Personal Information') }}</h3>
                        <p><strong>{{ __('messages.Name (AR)') }}:</strong> {{ $employee->first_name_ar }}
                            {{ $employee->last_name_ar }}</p>
                        <p><strong>{{ __('messages.Name (EN)') }}:</strong> {{ $employee->first_name_en }}
                            {{ $employee->last_name_en }}</p>
                        <p><strong>{{ __('messages.Email') }}:</strong> {{ $employee->email }}</p>
                        <p><strong>{{ __('messages.Phone Number') }}:</strong>
                            {{ $employee->phone_number ?? __('messages.N/A') }}</p>
                        <p><strong>{{ __('messages.Address') }}:</strong>
                            {{ $employee->address ?? __('messages.N/A') }}</p>
                        <p><strong>{{ __('messages.Date of Birth') }}:</strong>
                            {{ $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') : __('messages.N/A') }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Employment Information') }}</h3>
                        <p><strong>{{ __('messages.Hire Date') }}:</strong>
                            {{ \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') }}</p>
                        <p><strong>{{ __('messages.Job Title') }}:</strong>
                            {{ app()->getLocale() == 'ar' ? $employee->designation->name_ar ?? __('messages.N/A') : $employee->designation->name_en ?? __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Department') }}:</strong>
                            {{ app()->getLocale() == 'ar' ? $employee->department->name_ar ?? __('messages.N/A') : $employee->department->name_en ?? __('messages.N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Status') }}:</strong>
                            {{ __('messages.' . ucfirst($employee->status)) }}</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('employees.edit', $employee->id) }}"
                            class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-2">
                            {{ __('messages.Edit Employee') }}
                        </a>
                        <a href="{{ route('employees.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Employee Details') }}:
            {{ app()->getLocale() == 'ar' ? $employee->first_name_ar : $employee->first_name_en }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Personal Information') }}</h3>
                        <p><strong>{{ __('messages.Name (AR)') }}:</strong> {{ $employee->first_name_ar }}
                            {{ $employee->last_name_ar }}</p>
                        <p><strong>{{ __('messages.Name (EN)') }}:</strong> {{ $employee->first_name_en }}
                            {{ $employee->last_name_en }}</p>
                        <p><strong>{{ __('messages.Email') }}:</strong> {{ $employee->email }}</p>
                        <p><strong>{{ __('messages.Phone Number') }}:</strong> {{ $employee->phone_number ?? __('N/A') }}</p>
                        <p><strong>{{ __('messages.Address') }}:</strong> {{ $employee->address ?? __('N/A') }}</p>
                        <p><strong>{{ __('messages.Date of Birth') }}:</strong>
                            {{ $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') : __('N/A') }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Employment Information') }}</h3>
                        <p><strong>{{ __('messages.Hire Date') }}:</strong>
                            {{ \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') }}</p>
                        <p><strong>{{ __('messages.Job Title') }}:</strong>
                            {{ app()->getLocale() == 'ar' ? $employee->job_title_ar : $employee->job_title_en }}</p>
                        <p><strong>{{ __('messages.Department') }}:</strong>
                            {{ app()->getLocale() == 'ar' ? $employee->department_ar ?? __('N/A') : $employee->department_en ?? __('N/A') }}
                        </p>
                        <p><strong>{{ __('messages.Status') }}:</strong> {{ $employee->status }}</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('employees.edit', $employee->id) }}"
                            class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-2">
                            {{ __('messages.Edit Employee') }}
                        </a>
                        <a href="{{ route('employees.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
