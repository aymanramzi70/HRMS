<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Leave Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Manage Leave Requests') }}</h3>
                        @can('create leave request')
                            <a href="{{ route('leaves.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('messages.Submit New Request') }}
                            </a>
                        @endcan
                    </div>

                    {{-- Search and Filter Form --}}
                    <form method="GET" action="{{ route('leaves.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            @if (auth()->user()->hasAnyRole(['admin', 'manager']))
                                <div>
                                    <x-input-label for="employee_id" :value="__('messages.Employee')" />
                                    <select id="employee_id" name="employee_id"
                                        class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="">{{ __('messages.All Employees') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}"
                                                {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->first_name_en }} {{ $employee->last_name_en }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div>
                                <x-input-label for="leave_type_id" :value="__('messages.Leave Type')" />
                                <select id="leave_type_id" name="leave_type_id"
                                    class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">{{ __('messages.All Types') }}</option>
                                    @foreach ($leaveTypes as $leaveType)
                                        <option value="{{ $leaveType->id }}"
                                            {{ request('leave_type_id') == $leaveType->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? $leaveType->name_ar : $leaveType->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="status" :value="__('messages.Status')" />
                                <select id="status" name="status"
                                    class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                                        {{ __('messages.All Statuses') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                        {{ __('messages.Pending') }}</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                        {{ __('messages.Approved') }}</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                        {{ __('messages.Rejected') }}</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                        {{ __('messages.Cancelled') }}</option>
                                </select>
                            </div>
                            <div
                                class="flex items-end space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <x-primary-button>
                                    {{ __('messages.Apply') }}
                                </x-primary-button>
                                @if (request('employee_id') || request('leave_type_id') || request('status'))
                                    <a href="{{ route('leaves.index') }}"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        {{ __('messages.Clear Filters') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Employee Name') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Leave Type') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Date') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Total Days') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Status') }}</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('messages.Requested On') }}</th>
                                    <th scope="col" class="relative px-6 py-3"><span
                                            class="sr-only">{{ __('messages.Actions') }}</span></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($leaves as $leave)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $leave->employee->first_name_en }} {{ $leave->employee->last_name_en }}
                                            <br>
                                            <span class="text-gray-500 text-xs">({{ $leave->employee->first_name_ar }}
                                                {{ $leave->employee->last_name_ar }})</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $leave->leave_type_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $leave->start_date->format('Y-m-d') }} -
                                            {{ $leave->end_date->format('Y-m-d') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $leave->total_days }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if ($leave->status == 'approved') bg-green-100 text-green-800
                                                @elseif($leave->status == 'rejected') bg-red-100 text-red-800
                                                @elseif($leave->status == 'cancelled') bg-gray-100 text-gray-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ __('messages.' . ucfirst($leave->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $leave->created_at->format('Y-m-d') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @can('view leaves')
                                                <a href="{{ route('leaves.show', $leave->id) }}"
                                                    class="text-blue-600 hover:text-blue-900 mr-3">{{ __('messages.View') }}</a>
                                            @endcan
                                            @can('manage all leave requests')
                                                <a href="{{ route('leaves.edit', $leave->id) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('messages.Edit') }}</a>
                                                <form action="{{ route('leaves.destroy', $leave->id) }}" method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('{{ __('messages.Are you sure you want to delete this leave request?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900">{{ __('messages.Delete') }}</button>
                                                </form>
                                            @endcan
                                            @if ($leave->status == 'pending' && auth()->user()->can('approve leave request'))
                                                <form action="{{ route('leaves.approve', $leave->id) }}" method="POST"
                                                    class="inline-block ml-2"
                                                    onsubmit="return confirm('{{ __('messages.Are you sure you want to approve this request?') }}');">
                                                    @csrf
                                                    <button type="submit"
                                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-xs">{{ __('messages.Approve') }}</button>
                                                </form>
                                                <button type="button"
                                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs ml-2"
                                                    x-data=""
                                                    x-on:click.prevent="$dispatch('open-modal', 'reject-{{ $leave->id }}')">
                                                    {{ __('messages.Reject') }}
                                                </button>

                                                <x-modal name="reject-{{ $leave->id }}" :show="$errors->has('rejection_reason')" focusable>
                                                    <form method="post"
                                                        action="{{ route('leaves.reject', $leave->id) }}"
                                                        class="p-6">
                                                        @csrf
                                                        @method('post')

                                                        <h2 class="text-lg font-medium text-gray-900">
                                                            {{ __('messages.Reject Leave Request') }}
                                                        </h2>

                                                        <p class="mt-1 text-sm text-gray-600">
                                                            {{ __('messages.Please provide a reason for rejecting this leave request.') }}
                                                        </p>

                                                        <div class="mt-6">
                                                            <x-input-label for="rejection_reason"
                                                                value="{{ __('messages.Rejection Reason') }}"
                                                                class="sr-only" />
                                                            <textarea id="rejection_reason" name="rejection_reason" rows="3"
                                                                class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                                required>{{ old('rejection_reason') }}</textarea>
                                                            <x-input-error :messages="$errors->get('rejection_reason')" class="mt-2" />
                                                        </div>

                                                        <div class="mt-6 flex justify-end">
                                                            <x-secondary-button x-on:click="$dispatch('close')">
                                                                {{ __('messages.Cancel') }}
                                                            </x-secondary-button>

                                                            <x-danger-button class="ms-3">
                                                                {{ __('messages.Reject Request') }}
                                                            </x-danger-button>
                                                        </div>
                                                    </form>
                                                </x-modal>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7"
                                            class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                            {{ __('messages.No leave requests found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $leaves->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
