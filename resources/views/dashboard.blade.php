{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if (session('status'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Success!') }}</p>
                            <p>{{ session('status') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <h3 class="text-3xl font-extrabold text-gray-800 mb-8">{{ __('messages.Welcome') }},
                        {{ Auth::user()->name }}!</h3>

                    @if (Auth::user()->hasAnyRole(['admin', 'manager']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                            <a href="{{ route('employees.index') }}"
                                class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Total Employees') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $total_employees ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-users"></i>
                                </div>
                            </a>

                            <a href="{{ route('employees.index', ['status' => 'active']) }}"
                                class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Active Employees') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $active_employees ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </a>

                            <a href="{{ route('leaves.index', ['status' => 'pending']) }}"
                                class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Pending Leave Requests') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $pending_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </a>

                            <a href="{{ route('documents.index') }}"
                                class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Total Documents') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $total_documents ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Today\'s Attendance Summary') }}</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-indigo-100 text-indigo-700 mr-4">
                                            <i class="fas fa-user-tie fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Total Employees') }}: <span
                                                class="font-bold">{{ $total_employees ?? 0 }}</span></p>
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-green-100 text-green-700 mr-4">
                                            <i class="fas fa-check-circle fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Present Today') }}: <span
                                                class="font-bold">{{ $employees_present_today ?? 0 }}</span></p>
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-red-100 text-red-700 mr-4">
                                            <i class="fas fa-times-circle fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Absent Today') }}: <span
                                                class="font-bold">{{ $employees_absent_today ?? 0 }}</span></p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Latest Pending Leave Requests') }}</h4>
                                @if ($latest_pending_leaves->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No pending leave requests.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_pending_leaves as $leave)
                                            <li
                                                class="py-4 flex justify-between items-center hover:bg-gray-50 transition duration-150 ease-in-out px-2 rounded-md">
                                                <div>
                                                    <p class="text-base font-medium text-gray-900">
                                                        {{ $leave->employee->first_name_en }}
                                                        {{ $leave->employee->last_name_en }}
                                                        @if (app()->getLocale() == 'ar')
                                                            <span
                                                                class="text-gray-500 text-sm">({{ $leave->employee->first_name_ar }}
                                                                {{ $leave->employee->last_name_ar }})</span>
                                                        @endif
                                                    </p>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ app()->getLocale() == 'ar' ? $leave->leaveType->name_ar : $leave->leaveType->name_en }}
                                                        ({{ $leave->start_date->format('Y-m-d') }} -
                                                        {{ $leave->end_date->format('Y-m-d') }})
                                                    </p>
                                                </div>
                                                <a href="{{ route('leaves.show', $leave->id) }}"
                                                    class="text-blue-600 hover:underline font-semibold text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                    @elseif (Auth::user()->hasRole('employee'))
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'pending']) }}"
                                class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Pending Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_pending_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </a>

                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'approved']) }}"
                                class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Approved Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_approved_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </a>

                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'rejected']) }}"
                                class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Rejected Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_rejected_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </a>
                        </div>
                        <div
                            class="bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer md:col-span-3 lg:col-span-1">
                            <div>
                                <p class="text-sm uppercase font-semibold opacity-80">
                                    {{ __('messages.My Leave Balances') }}</p>
                                @forelse($my_leave_balances as $balance)
                                    <p class="text-xl font-bold mt-2">
                                        {{ app()->getLocale() == 'ar' ? $balance['type_name_ar'] : $balance['type_name_en'] }}:
                                        <span
                                            class="{{ $balance['available'] < 0 ? 'text-red-300' : 'text-green-300' }}">
                                            {{ number_format($balance['available'], 2) }} {{ __('messages.Days') }}
                                        </span>
                                    </p>
                                @empty
                                    <p class="text-xl font-bold mt-2">
                                        {{ __('messages.No leave balances found for this year.') }}</p>
                                @endforelse
                            </div>
                            <div class="text-5xl opacity-70">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Today\'s Attendance') }}</h4>
                                <div class="space-y-4">
                                    <p class="text-lg text-gray-700"><strong>{{ __('messages.Status') }}:</strong>
                                        <span class="font-bold">{{ $today_attendance_status }}</span>
                                    </p>
                                    @if ($check_in_time)
                                        <p class="text-lg text-gray-700">
                                            <strong>{{ __('messages.Check-in Time') }}:</strong> {{ $check_in_time }}
                                        </p>
                                    @endif
                                    @if ($check_out_time)
                                        <p class="text-lg text-gray-700">
                                            <strong>{{ __('messages.Check-out Time') }}:</strong>
                                            {{ $check_out_time }}
                                        </p>
                                    @endif
                                </div>

                                @if (Auth::user()->employee)
                                    <div class="mt-6">
                                        @if ($today_attendance_status == __('messages.Absent'))
                                            <form action="{{ route('attendance.check_in') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_id"
                                                    value="{{ Auth::user()->employee->id }}">
                                                <button type="submit"
                                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg transform transition duration-300 hover:scale-105">
                                                    {{ __('messages.Check In Now') }}
                                                </button>
                                            </form>
                                        @elseif($today_attendance_status == __('messages.Checked In') && !$check_out_time)
                                            <form action="{{ route('attendance.check_out') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_id"
                                                    value="{{ Auth::user()->employee->id }}">
                                                <button type="submit"
                                                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg transform transition duration-300 hover:scale-105">
                                                    {{ __('messages.Check Out Now') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Latest My Documents') }}</h4>
                                @if ($latest_my_documents->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No documents found.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_my_documents as $document)
                                            <li
                                                class="py-4 flex justify-between items-center hover:bg-gray-50 transition duration-150 ease-in-out px-2 rounded-md">
                                                <div>
                                                    <p class="text-base font-medium text-gray-900">
                                                        {{ app()->getLocale() == 'ar' ? $document->name_ar : $document->name_en }}
                                                    </p>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ __('messages.Uploaded On') }}:
                                                        {{ $document->created_at->format('Y-m-d') }}
                                                    </p>
                                                </div>
                                                <a href="{{ route('documents.show', $document->id) }}"
                                                    class="text-blue-600 hover:underline font-semibold text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
 --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Flash Messages --}}
                    @if (session('status'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Success!') }}</p>
                            <p>{{ session('status') }}</p>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md"
                            role="alert">
                            <p class="font-bold">{{ __('messages.Error!') }}</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <h3 class="text-3xl font-extrabold text-gray-800 mb-8">{{ __('messages.Welcome') }},
                        {{ Auth::user()->name }}!</h3>

                    {{-- Admin/Manager Dashboard Section --}}
                    @if (Auth::user()->hasAnyRole(['admin', 'manager']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                            {{-- Total Employees Card --}}
                            <a href="{{ route('employees.index') }}"
                                class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Total Employees') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $total_employees ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-users"></i>
                                </div>
                            </a>

                            {{-- Active Employees Card --}}
                            <a href="{{ route('employees.index', ['status' => 'active']) }}"
                                class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Active Employees') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $active_employees ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </a>

                            {{-- Pending Leaves Card --}}
                            <a href="{{ route('leaves.index', ['status' => 'pending']) }}"
                                class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Pending Leave Requests') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $pending_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </a>

                            {{-- Total Documents Card --}}
                            <a href="{{ route('documents.index') }}"
                                class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.Total Documents') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $total_documents ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </a>
                        </div>

                        {{-- Attendance Summary and Latest Pending Leaves --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            {{-- Today's Attendance Summary Card --}}
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Today\'s Attendance Summary') }}</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-indigo-100 text-indigo-700 mr-4">
                                            <i class="fas fa-user-tie fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Total Employees') }}: <span
                                                class="font-bold">{{ $total_employees ?? 0 }}</span></p>
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-green-100 text-green-700 mr-4">
                                            <i class="fas fa-check-circle fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Present Today') }}: <span
                                                class="font-bold">{{ $employees_present_today ?? 0 }}</span></p>
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <div class="p-3 rounded-full bg-red-100 text-red-700 mr-4">
                                            <i class="fas fa-times-circle fa-lg"></i>
                                        </div>
                                        <p class="text-lg">{{ __('messages.Absent Today') }}: <span
                                                class="font-bold">{{ $employees_absent_today ?? 0 }}</span></p>
                                    </div>
                                </div>
                            </div>

                            {{-- Latest Pending Leave Requests Card --}}
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Latest Pending Leave Requests') }}</h4>
                                @if ($latest_pending_leaves->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No pending leave requests.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_pending_leaves as $leave)
                                            <li
                                                class="py-4 flex justify-between items-center hover:bg-gray-50 transition duration-150 ease-in-out px-2 rounded-md">
                                                <div>
                                                    <p class="text-base font-medium text-gray-900">
                                                        {{ $leave->employee->first_name_en }}
                                                        {{ $leave->employee->last_name_en }}
                                                        @if (app()->getLocale() == 'ar')
                                                            <span
                                                                class="text-gray-500 text-sm">({{ $leave->employee->first_name_ar }}
                                                                {{ $leave->employee->last_name_ar }})</span>
                                                        @endif
                                                    </p>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ app()->getLocale() == 'ar' ? $leave->leaveType->name_ar : $leave->leaveType->name_en }}
                                                        ({{ $leave->start_date->format('Y-m-d') }} -
                                                        {{ $leave->end_date->format('Y-m-d') }})
                                                    </p>
                                                </div>
                                                <a href="{{ route('leaves.show', $leave->id) }}"
                                                    class="text-blue-600 hover:underline font-semibold text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        {{-- Employee Dashboard Section --}}
                    @elseif ($employee && Auth::user()->hasRole('employee'))
                        {{-- Added $employee check here --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                            {{-- My Pending Leaves Card --}}
                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'pending']) }}"
                                class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Pending Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_pending_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </a>

                            {{-- My Approved Leaves Card --}}
                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'approved']) }}"
                                class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Approved Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_approved_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </a>

                            {{-- My Rejected Leaves Card --}}
                            <a href="{{ route('leaves.index', ['employee_id' => Auth::user()->employee->id, 'status' => 'rejected']) }}"
                                class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Rejected Leaves') }}</p>
                                    <p class="text-4xl font-bold mt-2">{{ $my_rejected_leaves ?? 0 }}</p>
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </a>

                            {{-- My Leave Balances Card --}}
                            <div
                                class="bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl p-6 shadow-xl text-white flex items-center justify-between transform transition duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer md:col-span-3 lg:col-span-1">
                                <div>
                                    <p class="text-sm uppercase font-semibold opacity-80">
                                        {{ __('messages.My Leave Balances') }}</p>
                                    @forelse($my_leave_balances as $balance)
                                        <p class="text-xl font-bold mt-2">
                                            {{ app()->getLocale() == 'ar' ? $balance['type_name_ar'] : $balance['type_name_en'] }}:
                                            <span
                                                class="{{ $balance['available'] < 0 ? 'text-red-300' : 'text-green-300' }}">
                                                {{ number_format($balance['available'], 2) }}
                                                {{ __('messages.Days') }}
                                            </span>
                                        </p>
                                    @empty
                                        <p class="text-xl font-bold mt-2">
                                            {{ __('messages.No leave balances found for this year.') }}</p>
                                    @endforelse
                                </div>
                                <div class="text-5xl opacity-70">
                                    <i class="fas fa-balance-scale"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Employee Specific Info and Documents --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            {{-- Today's Attendance Status & Check-in/Out --}}
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Today\'s Attendance') }}</h4>
                                <div class="space-y-4">
                                    <p class="text-lg text-gray-700"><strong>{{ __('messages.Status') }}:</strong>
                                        <span class="font-bold">{{ $today_attendance_status }}</span></p>
                                    @if ($check_in_time)
                                        <p class="text-lg text-gray-700">
                                            <strong>{{ __('messages.Check-in Time') }}:</strong> {{ $check_in_time }}
                                        </p>
                                    @endif
                                    @if ($check_out_time)
                                        <p class="text-lg text-gray-700">
                                            <strong>{{ __('messages.Check-out Time') }}:</strong>
                                            {{ $check_out_time }}</p>
                                    @endif
                                </div>

                                {{-- Check In/Out Buttons --}}
                                @if (Auth::user()->employee)
                                    <div class="mt-6">
                                        @if ($today_attendance_status == __('messages.Absent'))
                                            <form action="{{ route('attendance.check_in') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_id"
                                                    value="{{ Auth::user()->employee->id }}">
                                                <button type="submit"
                                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg transform transition duration-300 hover:scale-105">
                                                    {{ __('messages.Check In Now') }}
                                                </button>
                                            </form>
                                        @elseif($today_attendance_status == __('messages.Checked In') && !$check_out_time)
                                            <form action="{{ route('attendance.check_out') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_id"
                                                    value="{{ Auth::user()->employee->id }}">
                                                <button type="submit"
                                                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg transform transition duration-300 hover:scale-105">
                                                    {{ __('messages.Check Out Now') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Latest My Documents Card --}}
                            <div class="bg-white rounded-xl p-6 shadow-xl">
                                <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">
                                    {{ __('messages.Latest My Documents') }}</h4>
                                @if ($latest_my_documents->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No documents found.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_my_documents as $document)
                                            <li
                                                class="py-4 flex justify-between items-center hover:bg-gray-50 transition duration-150 ease-in-out px-2 rounded-md">
                                                <div>
                                                    <p class="text-base font-medium text-gray-900">
                                                        {{ app()->getLocale() == 'ar' ? $document->name_ar : $document->name_en }}
                                                    </p>
                                                    <p class="text-sm text-gray-600 mt-1">
                                                        {{ __('messages.Uploaded On') }}:
                                                        {{ $document->created_at->format('Y-m-d') }}
                                                    </p>
                                                </div>
                                                <a href="{{ route('documents.show', $document->id) }}"
                                                    class="text-blue-600 hover:underline font-semibold text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif {{-- End of Employee Dashboard Section --}}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- Original Blade Template Code (commented out) --}}



{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if (session('status'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('status') }}</span>
                        </div>
                    @endif

                    <h3 class="text-xl font-semibold text-gray-800 mb-6">{{ __('messages.Welcome') }}, {{ Auth::user()->name }}!</h3>


                    @if (Auth::user()->hasAnyRole(['admin', 'manager']))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                            <div class="bg-blue-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-blue-500 text-white mr-4">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.Total Employees') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $total_employees ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="bg-green-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-green-500 text-white mr-4">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.Active Employees') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $active_employees ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="bg-yellow-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-yellow-500 text-white mr-4">
                                        <i class="fas fa-hourglass-half"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.Pending Leave Requests') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $pending_leaves ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="bg-purple-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-purple-500 text-white mr-4">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.Total Documents') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $total_documents ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-white rounded-lg p-4 shadow-md">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.Today\'s Attendance Summary') }}</h4>
                                <div class="flex items-center mb-2">
                                    <div class="p-2 rounded-full bg-indigo-500 text-white mr-3">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <p class="text-md text-gray-700">{{ __('messages.Total Employees') }}: <span class="font-bold">{{ $total_employees ?? 0 }}</span></p>
                                </div>
                                <div class="flex items-center mb-2">
                                    <div class="p-2 rounded-full bg-green-500 text-white mr-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <p class="text-md text-gray-700">{{ __('messages.Present Today') }}: <span class="font-bold">{{ $employees_present_today ?? 0 }}</span></p>
                                </div>
                                <div class="flex items-center">
                                    <div class="p-2 rounded-full bg-red-500 text-white mr-3">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <p class="text-md text-gray-700">{{ __('messages.Absent Today') }}: <span class="font-bold">{{ $employees_absent_today ?? 0 }}</span></p>
                                </div>
                            </div>


                            <div class="bg-white rounded-lg p-4 shadow-md">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.Latest Pending Leave Requests') }}</h4>
                                @if ($latest_pending_leaves->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No pending leave requests.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_pending_leaves as $leave)
                                            <li class="py-3 flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">
                                                        {{ $leave->employee->first_name_en }} {{ $leave->employee->last_name_en }}
                                                        ({{ app()->getLocale() == 'ar' ? $leave->employee->first_name_ar : '' }} {{ app()->getLocale() == 'ar' ? $leave->employee->last_name_ar : '' }})
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ app()->getLocale() == 'ar' ? $leave->leaveType->name_ar : $leave->leaveType->name_en }}
                                                        ({{ $leave->start_date->format('Y-m-d') }} - {{ $leave->end_date->format('Y-m-d') }})
                                                    </p>
                                                </div>
                                                <a href="{{ route('leaves.show', $leave->id) }}" class="text-blue-600 hover:underline text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                    @elseif (Auth::user()->hasRole('employee'))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

                            <div class="bg-yellow-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-yellow-500 text-white mr-4">
                                        <i class="fas fa-hourglass-half"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.My Pending Leaves') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $my_pending_leaves ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="bg-green-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-green-500 text-white mr-4">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.My Approved Leaves') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $my_approved_leaves ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="bg-red-100 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="p-3 rounded-full bg-red-500 text-white mr-4">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('messages.My Rejected Leaves') }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $my_rejected_leaves ?? 0 }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                            <div class="bg-white rounded-lg p-4 shadow-md">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.Today\'s Attendance') }}</h4>
                                <p class="text-md text-gray-700 mb-2"><strong>{{ __('messages.Status') }}:</strong> <span class="font-bold">{{ $today_attendance_status }}</span></p>
                                @if ($check_in_time)
                                    <p class="text-md text-gray-700 mb-2"><strong>{{ __('messages.Check-in Time') }}:</strong> {{ $check_in_time }}</p>
                                @endif
                                @if ($check_out_time)
                                    <p class="text-md text-gray-700 mb-2"><strong>{{ __('messages.Check-out Time') }}:</strong> {{ $check_out_time }}</p>
                                @endif
                                @if (Auth::user()->employee && $today_attendance_status == __('messages.Absent'))
                                    <form action="{{ route('attendance.check_in') }}" method="POST">
                                        @csrf
                                        <x-primary-button class="mt-4">{{ __('messages.Check In') }}</x-primary-button>
                                    </form>
                                @elseif(Auth::user()->employee && $today_attendance_status == __('messages.Checked In') && !$check_out_time)
                                    <form action="{{ route('attendance.check_out') }}" method="POST">
                                        @csrf
                                        <x-primary-button class="mt-4">{{ __('messages.Check Out') }}</x-primary-button>
                                    </form>
                                @endif
                            </div>


                            <div class="bg-white rounded-lg p-4 shadow-md">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.Latest My Documents') }}</h4>
                                @if ($latest_my_documents->isEmpty())
                                    <p class="text-gray-600">{{ __('messages.No documents found.') }}</p>
                                @else
                                    <ul class="divide-y divide-gray-200">
                                        @foreach ($latest_my_documents as $document)
                                            <li class="py-3 flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">
                                                        {{ app()->getLocale() == 'ar' ? $document->name_ar : $document->name_en }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ __('messages.Uploaded On') }}: {{ $document->created_at->format('Y-m-d') }}
                                                    </p>
                                                </div>
                                                <a href="{{ route('documents.show', $document->id) }}" class="text-blue-600 hover:underline text-sm">{{ __('messages.View') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900"> --}}

{{-- Welcome Message --}}
{{-- <h3 class="text-xl font-semibold mb-6">{{ __('messages.Welcome') }}, {{ Auth::user()->name }}!</h3>

                    @php
                        $user = Auth::user();
                    @endphp --}}

{{-- Admin Dashboard --}}
{{-- @if ($user->hasRole('admin'))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <x-dashboard-card title="{{ __('messages.Total Employees') }}"
                                value="{{ $total_employees ?? 0 }}" icon="users" />
                            <x-dashboard-card title="{{ __('messages.Employees On Leave Today') }}"
                                value="{{ $employees_on_leave ?? 0 }}" icon="calendar-alt" />
                            <x-dashboard-card title="{{ __('messages.Pending Leave Requests') }}"
                                value="{{ $pending_leave_requests ?? 0 }}" icon="hourglass-half" />
                            <x-dashboard-card title="{{ __('messages.Present Today') }}"
                                value="{{ $today_present ?? 0 }}" icon="check-circle" />
                        </div>
                    @endif --}}

{{-- Manager Dashboard --}}
{{-- @if ($user->hasRole('manager'))
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                            <x-dashboard-card title="{{ __('messages.Total Employees') }}"
                                value="{{ $total_employees ?? 0 }}" icon="users" />
                            <x-dashboard-card title="{{ __('messages.Pending Leave Requests') }}"
                                value="{{ $pending_leave_requests ?? 0 }}" icon="hourglass-half" />
                            <x-dashboard-card title="{{ __('messages.Upcoming Leaves') }}"
                                value="{{ $upcoming_leaves ?? 0 }}" icon="calendar-day" />
                        </div>

                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-4">{{ __('messages.Today\'s Attendance Summary') }}
                            </h3>
                            <div class="flex items-center space-x-4">
                                @if (!empty($today_attendance_summary))
                                    @foreach ($today_attendance_summary as $status => $count)
                                        <div class="p-4 bg-gray-100 rounded-lg text-center">
                                            <p class="text-2xl font-bold">{{ $count }}</p>
                                            <p class="text-sm text-gray-600">{{ __('messages.' . ucfirst($status)) }}
                                            </p>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-gray-500">{{ __('messages.No attendance recorded for today.') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif --}}

{{-- Employee Dashboard --}}
{{-- @if ($user->hasRole('employee') && $employee)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                            <x-dashboard-card title="{{ __('messages.My Pending Leaves') }}"
                                value="{{ $my_pending_leaves ?? 0 }}" icon="hourglass-half" />
                            <x-dashboard-card title="{{ __('messages.My Approved Leaves') }}"
                                value="{{ $my_approved_leaves ?? 0 }}" icon="check-circle" />
                            <x-dashboard-card title="{{ __('messages.Total Leave Days This Year') }}"
                                value="{{ $my_total_leave_days_this_year ?? 0 }}" icon="calendar-days" />
                        </div>

                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-4">{{ __('messages.My Today\'s Attendance') }}</h3>
                            @if ($my_last_check_in)
                                <p class="text-gray-700"><strong>{{ __('messages.Date') }}:</strong>
                                    {{ $my_last_check_in->date->format('Y-m-d') }}</p>
                                <p class="text-gray-700"><strong>{{ __('messages.Check-in Time') }}:</strong>
                                    {{ $my_last_check_in->check_in_time ?? __('messages.N/A') }}</p>
                                <p class="text-gray-700"><strong>{{ __('messages.Check-out Time') }}:</strong>
                                    {{ $my_last_check_in->check_out_time ?? __('messages.N/A') }}</p>
                                <p class="text-gray-700"><strong>{{ __('messages.Status') }}:</strong>
                                    {{ __('messages.' . ucfirst($my_last_check_in->status)) }}</p>
                                @if (!$my_last_check_in->check_out_time)
                                    <form action="{{ route('attendance.check_out') }}" method="POST"
                                        class="inline-block mt-4">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                        <x-primary-button>{{ __('messages.Check Out Now') }}</x-primary-button>
                                    </form>
                                @elseif(!$my_last_check_in->check_in_time)
                                    <form action="{{ route('attendance.check_in') }}" method="POST"
                                        class="inline-block mt-4">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                        <x-primary-button>{{ __('messages.Check In Now') }}</x-primary-button>
                                    </form>
                                @endif
                            @else
                                <p class="text-gray-500">{{ __('messages.No attendance record for today.') }}</p>
                                <form action="{{ route('attendance.check_in') }}" method="POST"
                                    class="inline-block mt-4">
                                    @csrf
                                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                    <x-primary-button>{{ __('messages.Check In Now') }}</x-primary-button>
                                </form>
                            @endif
                        </div>
                    @else --}}
{{-- Fallback for users without a specific role or linked employee profile --}}
{{-- <p class="text-gray-700">{{ __('messages.You are logged in!') }}</p>
                        @if (!$employee)
                            <p class="text-red-500 mt-2">
                                {{ __('messages.Your user account is not linked to an employee profile. Please contact administration.') }}
                            </p>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}


{{-- <x-app-layout> --}}
{{-- <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('messages.Dashboard') }}
    </h2>
</x-slot> --}}

{{-- <div class="hidden sm:flex sm:items-center sm:ms-6">
        <a href="{{ route('lang.switch', 'en') }}" class="text-sm text-gray-700 underline mx-2">English</a>
        <a href="{{ route('lang.switch', 'ar') }}" class="text-sm text-gray-700 underline mx-2">العربية</a>
    </div> --}}

{{-- <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                {{ __("messages.You're logged in!") }}
            </div>
        </div>
    </div>
</div> --}}
{{-- </x-app-layout> --}}
