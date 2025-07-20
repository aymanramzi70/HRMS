<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Employee') }}: <span class="text-indigo-600">{{ $employee->first_name_en }}
                {{ $employee->last_name_en }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 text-gray-900">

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

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Employee Details') }}</h3>
                    {{-- Added a title for the section --}}

                    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Include Employee Basic Fields --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the partial container --}}
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.Personal & Employment Information') }}</h4>
                            @include('employees.partials.form', [
                                'employee' => $employee,
                                'departments' => $departments,
                                'designations' => $designations,
                            ])
                        </div>

                        {{-- Include User Account Fields (for updating user email/password) --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the partial container --}}
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.User Account Information') }}</h4>
                            @include('employees.partials.user-account-form', ['employee' => $employee])
                        </div>

                        <div class="flex items-center justify-end mt-6"> {{-- Increased margin-top for button --}}
                            <x-primary-button class="ms-4 bg-indigo-600 hover:bg-indigo-700"> {{-- Changed button color --}}
                                <i class="fas fa-save mr-2"></i> {{ __('messages.Update Employee') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Employee') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                        @csrf
                        @method('PUT')

                        @include('employees.partials.form', [
                            'employee' => $employee,
                            'departments' => $departments,
                            'designations' => $designations,
                        ])

                        @include('employees.partials.user-account-form', ['employee' => $employee])

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('messages.Update Employee') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}




{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Employee') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                        @csrf
                        @method('PUT') --}}

{{-- تضمين الحقول الأساسية للموظف --}}
{{-- @include('employees.partials.form', [
                            'employee' => $employee,
                            'departments' => $departments,
                            'designations' => $designations,
                        ]) --}}

{{-- تضمين حقول حساب المستخدم --}}
{{-- @include('employees.partials.user-account-form', ['employee' => $employee])

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('messages.Update Employee') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}



{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Employee') }}:
            {{ app()->getLocale() == 'ar' ? $employee->first_name_ar : $employee->first_name_en }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="first_name_ar" :value="__('First Name (AR)')" />
                            <x-text-input id="first_name_ar" class="block mt-1 w-full" type="text"
                                name="first_name_ar" :value="old('first_name_ar', $employee->first_name_ar)" required autofocus />
                            <x-input-error :messages="$errors->get('first_name_ar')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="last_name_ar" :value="__('Last Name (AR)')" />
                            <x-text-input id="last_name_ar" class="block mt-1 w-full" type="text" name="last_name_ar"
                                :value="old('last_name_ar', $employee->last_name_ar)" required />
                            <x-input-error :messages="$errors->get('last_name_ar')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="first_name_en" :value="__('First Name (EN)')" />
                            <x-text-input id="first_name_en" class="block mt-1 w-full" type="text"
                                name="first_name_en" :value="old('first_name_en', $employee->first_name_en)" required />
                            <x-input-error :messages="$errors->get('first_name_en')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="last_name_en" :value="__('Last Name (EN)')" />
                            <x-text-input id="last_name_en" class="block mt-1 w-full" type="text" name="last_name_en"
                                :value="old('last_name_en', $employee->last_name_en)" required />
                            <x-input-error :messages="$errors->get('last_name_en')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                :value="old('email', $employee->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="phone_number" :value="__('Phone Number')" />
                            <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number"
                                :value="old('phone_number', $employee->phone_number)" />
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" class="block mt-1 w-full" type="text" name="address"
                                :value="old('address', $employee->address)" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                            <x-text-input id="date_of_birth" class="block mt-1 w-full" type="date"
                                name="date_of_birth" :value="old('date_of_birth', $employee->date_of_birth)" />
                            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="hire_date" :value="__('Hire Date')" />
                            <x-text-input id="hire_date" class="block mt-1 w-full" type="date" name="hire_date"
                                :value="old('hire_date', $employee->hire_date)" required />
                            <x-input-error :messages="$errors->get('hire_date')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="job_title_ar" :value="__('Job Title (AR)')" />
                            <x-text-input id="job_title_ar" class="block mt-1 w-full" type="text" name="job_title_ar"
                                :value="old('job_title_ar', $employee->job_title_ar)" required />
                            <x-input-error :messages="$errors->get('job_title_ar')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="job_title_en" :value="__('Job Title (EN)')" />
                            <x-text-input id="job_title_en" class="block mt-1 w-full" type="text" name="job_title_en"
                                :value="old('job_title_en', $employee->job_title_en)" required />
                            <x-input-error :messages="$errors->get('job_title_en')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="department_ar" :value="__('Department (AR)')" />
                            <x-text-input id="department_ar" class="block mt-1 w-full" type="text"
                                name="department_ar" :value="old('department_ar', $employee->department_ar)" />
                            <x-input-error :messages="$errors->get('department_ar')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="department_en" :value="__('Department (EN)')" />
                            <x-text-input id="department_en" class="block mt-1 w-full" type="text"
                                name="department_en" :value="old('department_en', $employee->department_en)" />
                            <x-input-error :messages="$errors->get('department_en')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="active"
                                    {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>
                                    {{ __('messages.Active') }}</option>
                                <option value="on_leave"
                                    {{ old('status', $employee->status) == 'on_leave' ? 'selected' : '' }}>
                                    {{ __('messages.On Leave') }}</option>
                                <option value="terminated"
                                    {{ old('status', $employee->status) == 'terminated' ? 'selected' : '' }}>
                                    {{ __('messages.Terminated') }}</option>
                                <option value="resigned"
                                    {{ old('status', $employee->status) == 'resigned' ? 'selected' : '' }}>
                                    {{ __('messages.Resigned') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                            @csrf
                            @method('PUT')

                            @include('employees.partials.user-account-form', ['employee' => $employee])

                            <div class="flex items-center justify-end mt-4">
                                <x-primary-button class="ms-4">
                                    {{ __('messages.Update Employee') }}
                                </x-primary-button>
                            </div>
                        </form>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('messages.Update Employee') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
