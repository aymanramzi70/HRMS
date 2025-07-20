<div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Main grid for two columns --}}
    {{-- Employee --}}
    <div>
        <x-input-label for="employee_id" :value="__('messages.Employee')" />
        <select id="employee_id" name="employee_id"
            class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            required>
            <option value="">{{ __('messages.Select Employee') }}</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    {{ old('employee_id', $leaveBalance->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                    {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }}
                    {{ $employee->last_name_ar }})
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
    </div>

    {{-- Leave Type --}}
    <div>
        <x-input-label for="leave_type_id" :value="__('messages.Leave Type')" />
        <select id="leave_type_id" name="leave_type_id"
            class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            required>
            <option value="">{{ __('messages.Select Leave Type') }}</option>
            @foreach ($leaveTypes as $leaveType)
                <option value="{{ $leaveType->id }}"
                    {{ old('leave_type_id', $leaveBalance->leave_type_id ?? '') == $leaveType->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $leaveType->name_ar : $leaveType->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('leave_type_id')" />
    </div>

    {{-- Year --}}
    <div>
        <x-input-label for="year" :value="__('messages.Year')" />
        <select id="year" name="year"
            class="block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            required>
            @foreach (range(\Carbon\Carbon::now()->year - 2, \Carbon\Carbon::now()->year + 5) as $y)
                <option value="{{ $y }}"
                    {{ old('year', $leaveBalance->year ?? \Carbon\Carbon::now()->year) == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('year')" />
    </div>

    {{-- Total Days --}}
    <div>
        <x-input-label for="total_days" :value="__('messages.Total Days')" />
        <x-text-input id="total_days" name="total_days" type="number" step="0.01" min="0"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            :value="old('total_days', $leaveBalance->total_days ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('total_days')" />
    </div>

    {{-- Used Days --}}
    <div>
        <x-input-label for="used_days" :value="__('messages.Used Days')" />
        <x-text-input id="used_days" name="used_days" type="number" step="0.01" min="0"
            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            :value="old('used_days', $leaveBalance->used_days ?? 0)" required />
        <x-input-error class="mt-2" :messages="$errors->get('used_days')" />
    </div>
</div>
