<x-app-layout>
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
