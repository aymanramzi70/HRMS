<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Employee Name (Hidden for employees submitting their own leave) --}}
    @if (auth()->user()->hasAnyRole(['admin', 'manager']))
        <div>
            <x-input-label for="employee_id" :value="__('messages.Employee')" />
            <select id="employee_id" name="employee_id"
                class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required>
                <option value="">{{ __('messages.Select Employee') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ old('employee_id', $leave->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->first_name_en }} {{ $employee->last_name_en }} ({{ $employee->first_name_ar }}
                        {{ $employee->last_name_ar }})
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('employee_id')" />
        </div>
    @else
        {{-- For regular employees, the employee_id is set to their own ID automatically --}}
        <input type="hidden" name="employee_id" value="{{ auth()->user()->employee->id ?? '' }}">
    @endif

    {{-- Leave Type --}}
    <div>
        <x-input-label for="leave_type_id" :value="__('messages.Leave Type')" />
        <select id="leave_type_id" name="leave_type_id"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            <option value="">{{ __('messages.Select Leave Type') }}</option>
            @foreach ($leaveTypes as $leaveType)
                <option value="{{ $leaveType->id }}"
                    {{ old('leave_type_id', $leave->leave_type_id ?? '') == $leaveType->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'ar' ? $leaveType->name_ar : $leaveType->name_en }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('leave_type_id')" />
    </div>

    {{-- Start Date --}}
    <div>
        <x-input-label for="start_date" :value="__('messages.Start Date')" />
        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', $leave->start_date?->format('Y-m-d') ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
    </div>

    {{-- End Date --}}
    <div>
        <x-input-label for="end_date" :value="__('messages.End Date')" />
        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', $leave->end_date?->format('Y-m-d') ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
    </div>
</div>

{{-- Reason --}}
<div class="mt-4">
    <x-input-label for="reason" :value="__('messages.Reason')" />
    <textarea id="reason" name="reason" rows="4"
        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        required>{{ old('reason', $leave->reason ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('reason')" />
</div>

{{-- Status (Only visible/editable for Admin/Manager) --}}
@if (auth()->user()->hasAnyRole(['admin', 'manager']))
    <div class="mt-4">
        <x-input-label for="status" :value="__('messages.Status')" />
        <select id="status" name="status"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            @foreach (['pending', 'approved', 'rejected', 'cancelled'] as $statusOption)
                <option value="{{ $statusOption }}"
                    {{ old('status', $leave->status ?? '') == $statusOption ? 'selected' : '' }}>
                    {{ __('messages.' . ucfirst($statusOption)) }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>

    {{-- Rejection Reason (Only visible for Admin/Manager if status is rejected) --}}
    <div x-data="{ status: '{{ old('status', $leave->status ?? '') }}' }" class="mt-4">
        <template x-if="status === 'rejected'">
            <div>
                <x-input-label for="rejection_reason" :value="__('messages.Rejection Reason')" />
                <textarea id="rejection_reason" name="rejection_reason" rows="2"
                    class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('rejection_reason', $leave->rejection_reason ?? '') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('rejection_reason')" />
            </div>
        </template>
        <input type="hidden" x-model="status" name="status_hidden"> {{-- Hidden input to track status for Alpine.js --}}
    </div>

    {{-- Script to update Alpine.js status variable when select changes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const hiddenStatusInput = document.querySelector('input[name="status_hidden"]');
            if (statusSelect && hiddenStatusInput) {
                statusSelect.addEventListener('change', function() {
                    hiddenStatusInput.value = this.value;
                });
            }
        });
    </script>
@else
    {{-- Hidden status for regular employees submitting leave, defaults to 'pending' --}}
    <input type="hidden" name="status" value="{{ $leave->status ?? 'pending' }}">
@endif
