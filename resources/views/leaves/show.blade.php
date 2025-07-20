<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Leave Request Details') }}:
            <span class="text-indigo-600">
                {{ $leave->employee->first_name_en }} {{ $leave->employee->last_name_en }}
                ({{ $leave->employee->first_name_ar }} {{ $leave->employee->last_name_ar }})
            </span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                        {{ __('messages.Leave Request Information') }}</h3> {{-- Added a main title for the section --}}

                    {{-- Request Information Section --}}
                    <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Request Information') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                            <p><strong>{{ __('messages.Employee Name') }}:</strong>
                                {{ $leave->employee->first_name_en }} {{ $leave->employee->last_name_en }}
                                ({{ $leave->employee->first_name_ar }} {{ $leave->employee->last_name_ar }})</p>
                            <p><strong>{{ __('messages.Leave Type') }}:</strong> {{ $leave->leave_type_name }}</p>
                            <p><strong>{{ __('messages.Start Date') }}:</strong>
                                {{ $leave->start_date->format('Y-m-d') }}</p>
                            <p><strong>{{ __('messages.End Date') }}:</strong> {{ $leave->end_date->format('Y-m-d') }}
                            </p>
                            <p><strong>{{ __('messages.Total Days') }}:</strong> {{ $leave->total_days }}</p>
                            <p class="md:col-span-2"><strong>{{ __('messages.Reason') }}:</strong>
                                {{ $leave->reason }}</p> {{-- Span two columns --}}
                            <p><strong>{{ __('messages.Status') }}:</strong>
                                <span
                                    class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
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
                    </div>

                    {{-- Approval Information Section --}}
                    @if ($leave->approved_by)
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Card-like styling for sections --}}
                            <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                                {{ __('messages.Approval Information') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                                <p><strong>{{ __('messages.Approved/Rejected By') }}:</strong>
                                    {{ $leave->approver->name ?? __('messages.N/A') }}</p>
                                <p><strong>{{ __('messages.Approval Date') }}:</strong>
                                    {{ $leave->updated_at->format('Y-m-d H:i') }}</p>
                                @if ($leave->rejection_reason)
                                    <p class="md:col-span-2"><strong>{{ __('messages.Rejection Reason') }}:</strong>
                                        {{ $leave->rejection_reason }}</p> {{-- Span two columns --}}
                                @endif
                            </div>
                        </div>
                    @endif

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        @can('manage all leave requests')
                            <a href="{{ route('leaves.edit', $leave->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-edit mr-2"></i> {{ __('messages.Edit Request') }}
                            </a>
                        @endcan
                        <a href="{{ route('leaves.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to List') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
