<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Request Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Request Information') }}</h3>
                        <p><strong>{{ __('messages.Employee Name') }}:</strong> {{ $leave->employee->first_name_en }}
                            {{ $leave->employee->last_name_en }} ({{ $leave->employee->first_name_ar }}
                            {{ $leave->employee->last_name_ar }})</p>
                        <p><strong>{{ __('messages.Leave Type') }}:</strong> {{ $leave->leave_type_name }}</p>
                        <p><strong>{{ __('messages.Start Date') }}:</strong> {{ $leave->start_date->format('Y-m-d') }}
                        </p>
                        <p><strong>{{ __('messages.End Date') }}:</strong> {{ $leave->end_date->format('Y-m-d') }}</p>
                        <p><strong>{{ __('messages.Total Days') }}:</strong> {{ $leave->total_days }}</p>
                        <p><strong>{{ __('messages.Reason') }}:</strong> {{ $leave->reason }}</p>
                        <p><strong>{{ __('messages.Status') }}:</strong>
                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($leave->status == 'approved') bg-green-100 text-green-800
                                @elseif($leave->status == 'rejected') bg-red-100 text-red-800
                                @elseif($leave->status == 'cancelled') bg-gray-100 text-gray-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ __('messages.' . ucfirst($leave->status)) }}
                            </span>
                        </p>
                        <p><strong>{{ __('messages.Requested On') }}:</strong>
                            {{ $leave->created_at->format('Y-m-d H:i') }}</p>
                    </div>

                    @if ($leave->approved_by)
                        <div class="mb-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Approval Information') }}</h3>
                            <p><strong>{{ __('messages.Approved/Rejected By') }}:</strong>
                                {{ $leave->approver->name ?? __('messages.N/A') }}</p>
                            <p><strong>{{ __('messages.Approval Date') }}:</strong>
                                {{ $leave->updated_at->format('Y-m-d H:i') }}</p>
                            @if ($leave->rejection_reason)
                                <p><strong>{{ __('messages.Rejection Reason') }}:</strong>
                                    {{ $leave->rejection_reason }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('leaves.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
