<div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Main grid for two columns --}}
    {{-- Employee Name --}}
    <div>
        <x-input-label for="employee_id" :value="__('messages.Employee')" />
        <select id="employee_id" name="employee_id"
            class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            required>
            <option value="">{{ __('messages.Select Employee') }}</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    {{ old('employee_id', $attendance->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                    {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }}
                    {{ $employee->last_name_ar }})
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
    </div>

    {{-- Date --}}
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="date" :value="__('messages.Date')" />
        <x-text-input id="date" name="date" type="date"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            :value="old('date', $attendance->date?->format('Y-m-d') ?? \Carbon\Carbon::now()->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('date')" />
    </div>

    {{-- Check-in Time --}}
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="check_in_time" :value="__('messages.Check-in Time')" />
        <x-text-input id="check_in_time" name="check_in_time" type="time"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            :value="old('check_in_time', $attendance->check_in_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_in_time')" />
    </div>

    {{-- Check-out Time --}}
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="check_out_time" :value="__('messages.Check-out Time')" />
        <x-text-input id="check_out_time" name="check_out_time" type="time"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            :value="old('check_out_time', $attendance->check_out_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_out_time')" />
    </div>

    {{-- Status --}}
    <div> {{-- Removed mt-4, gap handles spacing --}}
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            required>
            @foreach (['present', 'absent', 'on_leave', 'holiday'] as $statusOption)
                <option value="{{ $statusOption }}"
                    {{ old('status', $attendance->status ?? '') == $statusOption ? 'selected' : '' }}>
                    {{ __('messages.' . ucfirst($statusOption)) }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div>



{{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="employee_id" :value="__('messages.Employee')" />
        <select id="employee_id" name="employee_id"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            <option value="">{{ __('messages.Select Employee') }}</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    {{ old('employee_id', $attendance->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                    {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }}
                    {{ $employee->last_name_ar }})
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
    </div>

    <div>
        <x-input-label for="date" :value="__('messages.Date')" />
        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $attendance->date?->format('Y-m-d') ?? \Carbon\Carbon::now()->format('Y-m-d'))"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('date')" />
    </div>

    <div>
        <x-input-label for="check_in_time" :value="__('messages.Check-in Time')" />
        <x-text-input id="check_in_time" name="check_in_time" type="time" class="mt-1 block w-full"
            :value="old('check_in_time', $attendance->check_in_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_in_time')" />
    </div>

    <div>
        <x-input-label for="check_out_time" :value="__('messages.Check-out Time')" />
        <x-text-input id="check_out_time" name="check_out_time" type="time" class="mt-1 block w-full"
            :value="old('check_out_time', $attendance->check_out_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_out_time')" />
    </div>

    <div>
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            @foreach (['present', 'absent', 'on_leave', 'holiday'] as $statusOption)
                <option value="{{ $statusOption }}"
                    {{ old('status', $attendance->status ?? '') == $statusOption ? 'selected' : '' }}>
                    {{ __('messages.' . ucfirst($statusOption)) }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div> --}}

{{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> --}}
{{-- Employee Name --}}
{{-- <div>
        <x-input-label for="employee_id" :value="__('Employee')" />
        <select id="employee_id" name="employee_id" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">{{ __('Select Employee') }}</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" {{ old('employee_id', $attendance->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                    {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }} {{ $employee->last_name_ar }})
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
    </div> --}}

{{-- Date --}}
{{-- <div>
        <x-input-label for="date" :value="__('Date')" />
        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $attendance->date->format('Y-m-d') ?? \Carbon\Carbon::now()->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('date')" />
    </div> --}}

{{-- Check-in Time --}}
{{-- <div>
        <x-input-label for="check_in_time" :value="__('Check-in Time')" />
        <x-text-input id="check_in_time" name="check_in_time" type="time" class="mt-1 block w-full" :value="old('check_in_time', $attendance->check_in_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_in_time')" />
    </div> --}}

{{-- Check-out Time --}}
{{-- <div>
        <x-input-label for="check_out_time" :value="__('Check-out Time')" />
        <x-text-input id="check_out_time" name="check_out_time" type="time" class="mt-1 block w-full" :value="old('check_out_time', $attendance->check_out_time ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('check_out_time')" />
    </div> --}}

{{-- Status --}}
{{-- <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach (['present', 'absent', 'on_leave', 'holiday'] as $statusOption)
                <option value="{{ $statusOption }}" {{ old('status', $attendance->status ?? '') == $statusOption ? 'selected' : '' }}>
                    {{ __($statusOption) }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div> --}}
