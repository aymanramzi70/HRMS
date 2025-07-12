<x-app-layout>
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

                        {{-- تضمين الحقول الأساسية للموظف --}}
                        @include('employees.partials.form', [
                            'employee' => $employee,
                            'departments' => $departments,
                            'designations' => $designations,
                        ])

                        {{-- تضمين حقول حساب المستخدم --}}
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
</x-app-layout>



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
