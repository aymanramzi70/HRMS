<div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Main grid for two columns --}}
    <!-- First Name (AR) -->
    <div>
        <x-input-label for="first_name_ar" :value="__('messages.First Name (AR)')" />
        <x-text-input id="first_name_ar"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="first_name_ar" :value="old('first_name_ar', $employee->first_name_ar ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('first_name_ar')" class="mt-2" />
    </div>

    <!-- Last Name (AR) -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="last_name_ar" :value="__('messages.Last Name (AR)')" />
        <x-text-input id="last_name_ar"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="last_name_ar" :value="old('last_name_ar', $employee->last_name_ar ?? '')" required />
        <x-input-error :messages="$errors->get('last_name_ar')" class="mt-2" />
    </div>

    <!-- First Name (EN) -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="first_name_en" :value="__('messages.First Name (EN)')" />
        <x-text-input id="first_name_en"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="first_name_en" :value="old('first_name_en', $employee->first_name_en ?? '')" required />
        <x-input-error :messages="$errors->get('first_name_en')" class="mt-2" />
    </div>

    <!-- Last Name (EN) -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="last_name_en" :value="__('messages.Last Name (EN)')" />
        <x-text-input id="last_name_en"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="last_name_en" :value="old('last_name_en', $employee->last_name_en ?? '')" required />
        <x-input-error :messages="$errors->get('last_name_en')" class="mt-2" />
    </div>

    <!-- Email Address -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="email" :value="__('messages.Email')" />
        <x-text-input id="email"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="email" name="email" :value="old('email', $employee->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Phone Number -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="phone_number" :value="__('messages.Phone Number')" />
        <x-text-input id="phone_number"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="phone_number" :value="old('phone_number', $employee->phone_number ?? '')" />
        <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
    </div>

    <!-- Address -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="address" :value="__('messages.Address')" />
        <x-text-input id="address"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="text" name="address" :value="old('address', $employee->address ?? '')" />
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
    </div>

    <!-- Date of Birth -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="date_of_birth" :value="__('messages.Date of Birth')" />
        <x-text-input id="date_of_birth"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="date" name="date_of_birth" :value="old('date_of_birth', $employee->date_of_birth?->format('Y-m-d') ?? '')" />
        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
    </div>

    <!-- Hire Date -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="hire_date" :value="__('messages.Hire Date')" />
        <x-text-input id="hire_date"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            type="date" name="hire_date" :value="old('hire_date', $employee->hire_date?->format('Y-m-d') ?? '')" required />
        <x-input-error :messages="$errors->get('hire_date')" class="mt-2" />
    </div>

    <!-- Department (Dropdown) -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="department_id" :value="__('messages.Department')" />
        <select id="department_id" name="department_id"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">{{ __('messages.Select Department') }}</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $department->name_ar : $department->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
    </div>

    <!-- Designation (Dropdown) -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="designation_id" :value="__('messages.Designation')" />
        <select id="designation_id" name="designation_id"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">{{ __('messages.Select Designation') }}</option>
            @foreach ($designations as $designation)
                <option value="{{ $designation->id }}"
                    {{ old('designation_id', $employee->designation_id ?? '') == $designation->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $designation->name_ar : $designation->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('designation_id')" class="mt-2" />
    </div>

    <!-- Status -->
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <option value="active" {{ old('status', $employee->status ?? '') == 'active' ? 'selected' : '' }}>
                {{ __('messages.Active') }}</option>
            <option value="on_leave" {{ old('status', $employee->status ?? '') == 'on_leave' ? 'selected' : '' }}>
                {{ __('messages.On Leave') }}</option>
            <option value="terminated" {{ old('status', $employee->status ?? '') == 'terminated' ? 'selected' : '' }}>
                {{ __('messages.Terminated') }}</option>
            <option value="resigned" {{ old('status', $employee->status ?? '') == 'resigned' ? 'selected' : '' }}>
                {{ __('messages.Resigned') }}</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>


{{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- First Name (AR) -->
    <div>
        <x-input-label for="first_name_ar" :value="__('messages.First Name (AR)')" />
        <x-text-input id="first_name_ar" class="block mt-1 w-full" type="text" name="first_name_ar" :value="old('first_name_ar', $employee->first_name_ar ?? '')"
            required autofocus />
        <x-input-error :messages="$errors->get('first_name_ar')" class="mt-2" />
    </div>

    <!-- Last Name (AR) -->
    <div class="mt-4">
        <x-input-label for="last_name_ar" :value="__('messages.Last Name (AR)')" />
        <x-text-input id="last_name_ar" class="block mt-1 w-full" type="text" name="last_name_ar" :value="old('last_name_ar', $employee->last_name_ar ?? '')"
            required />
        <x-input-error :messages="$errors->get('last_name_ar')" class="mt-2" />
    </div>

    <!-- First Name (EN) -->
    <div class="mt-4">
        <x-input-label for="first_name_en" :value="__('messages.First Name (EN)')" />
        <x-text-input id="first_name_en" class="block mt-1 w-full" type="text" name="first_name_en" :value="old('first_name_en', $employee->first_name_en ?? '')"
            required />
        <x-input-error :messages="$errors->get('first_name_en')" class="mt-2" />
    </div>

    <!-- Last Name (EN) -->
    <div class="mt-4">
        <x-input-label for="last_name_en" :value="__('messages.Last Name (EN)')" />
        <x-text-input id="last_name_en" class="block mt-1 w-full" type="text" name="last_name_en" :value="old('last_name_en', $employee->last_name_en ?? '')"
            required />
        <x-input-error :messages="$errors->get('last_name_en')" class="mt-2" />
    </div>

    <!-- Email Address -->
    <div class="mt-4">
        <x-input-label for="email" :value="__('messages.Email')" />
        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $employee->email ?? '')"
            required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Phone Number -->
    <div class="mt-4">
        <x-input-label for="phone_number" :value="__('messages.Phone Number')" />
        <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number"
            :value="old('phone_number', $employee->phone_number ?? '')" />
        <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
    </div>

    <!-- Address -->
    <div class="mt-4">
        <x-input-label for="address" :value="__('messages.Address')" />
        <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address', $employee->address ?? '')" />
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
    </div>

    <!-- Date of Birth -->
    <div class="mt-4">
        <x-input-label for="date_of_birth" :value="__('messages.Date of Birth')" />
        <x-text-input id="date_of_birth" class="block mt-1 w-full" type="date" name="date_of_birth"
            :value="old('date_of_birth', $employee->date_of_birth?->format('Y-m-d') ?? '')" />
        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
    </div>

    <!-- Hire Date -->
    <div class="mt-4">
        <x-input-label for="hire_date" :value="__('messages.Hire Date')" />
        <x-text-input id="hire_date" class="block mt-1 w-full" type="date" name="hire_date" :value="old('hire_date', $employee->hire_date?->format('Y-m-d') ?? '')"
            required />
        <x-input-error :messages="$errors->get('hire_date')" class="mt-2" />
    </div>

    <!-- Department (Dropdown) -->
    <div class="mt-4">
        <x-input-label for="department_id" :value="__('messages.Department')" />
        <select id="department_id" name="department_id"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">{{ __('messages.Select Department') }}</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $department->name_ar : $department->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
    </div>

    <!-- Designation (Dropdown) -->
    <div class="mt-4">
        <x-input-label for="designation_id" :value="__('messages.Designation')" />
        <select id="designation_id" name="designation_id"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">{{ __('messages.Select Designation') }}</option>
            @foreach ($designations as $designation)
                <option value="{{ $designation->id }}"
                    {{ old('designation_id', $employee->designation_id ?? '') == $designation->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $designation->name_ar : $designation->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('designation_id')" class="mt-2" />
    </div>

    <!-- Status -->
    <div class="mt-4">
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="active" {{ old('status', $employee->status ?? '') == 'active' ? 'selected' : '' }}>
                {{ __('messages.Active') }}</option>
            <option value="on_leave" {{ old('status', $employee->status ?? '') == 'on_leave' ? 'selected' : '' }}>
                {{ __('messages.On Leave') }}</option>
            <option value="terminated"
                {{ old('status', $employee->status ?? '') == 'terminated' ? 'selected' : '' }}>
                {{ __('messages.Terminated') }}</option>
            <option value="resigned" {{ old('status', $employee->status ?? '') == 'resigned' ? 'selected' : '' }}>
                {{ __('messages.Resigned') }}</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div> --}}
