{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.All Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('messages.Your Notifications') }}</h3>
                        <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
                            @csrf
                            <x-primary-button type="submit">
                                {{ __('messages.Mark All As Read') }}
                            </x-primary-button>
                        </form>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @forelse ($notifications as $notification)
                        <div
                            class="p-4 mb-3 rounded-lg shadow-sm {{ $notification->read_at ? 'bg-gray-100' : 'bg-blue-50' }}">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                            {{ __('messages.New Leave Request') }}
                                        @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                            {{ __('messages.Leave Status Updated') }}
                                        @else
                                            {{ __('messages.New Notification') }}
                                        @endif
                                    </p>
                                    <p class="text-sm text-gray-700">
                                        @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                            {{ __('messages.By') }}
                                            {{ app()->getLocale() == 'ar' ? $notification->data['employee_name_ar'] : $notification->data['employee_name_en'] }}
                                            ({{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }})
                                            {{ __('messages.from') }} {{ $notification->data['start_date'] }}
                                            {{ __('messages.to') }} {{ $notification->data['end_date'] }}
                                        @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                            {{ __('messages.Your request for') }}
                                            {{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }}
                                            ({{ $notification->data['start_date'] }} -
                                            {{ $notification->data['end_date'] }})
                                            {{ __('messages.is now') }} <span
                                                class="font-bold">{{ __('messages.' . ucfirst($notification->data['new_status'])) }}</span>.
                                            @if ($notification->data['new_status'] == 'rejected' && isset($notification->data['rejection_reason']))
                                                <br> {{ __('messages.Reason') }}:
                                                {{ $notification->data['rejection_reason'] }}
                                            @endif
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}
                                    </p>
                                    @if (!$notification->read_at)
                                        <a href="{{ route('notifications.markAsRead', $notification->id) }}"
                                            class="text-blue-600 hover:underline text-sm mt-1 block">{{ __('messages.Mark as Read') }}</a>
                                    @else
                                        <span class="text-gray-500 text-sm mt-1 block">{{ __('messages.Read') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600">{{ __('messages.No notifications yet.') }}</p>
                    @endforelse

                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.All Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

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

                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-800">{{ __('messages.Your Notifications') }}</h3>
                        <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
                            @csrf
                            <x-primary-button type="submit" class="bg-indigo-600 hover:bg-indigo-700">
                                {{-- Changed button color --}}
                                <i class="fas fa-check-double mr-2"></i> {{ __('messages.Mark All As Read') }}
                            </x-primary-button>
                        </form>
                    </div>

                    @forelse ($notifications as $notification)
                        <div
                            class="p-4 mb-4 rounded-lg shadow-sm flex items-start space-x-4 {{ $notification->read_at ? 'bg-gray-100 text-gray-600' : 'bg-blue-50 text-gray-900 font-medium' }} {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                            {{-- Added space-x, dynamic background/text colors based on read_at --}}
                            <div
                                class="p-3 rounded-full {{ $notification->read_at ? 'bg-gray-300' : 'bg-blue-500' }} text-white flex-shrink-0">
                                @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                    <i class="fas fa-paper-plane"></i>
                                @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                    <i class="fas fa-calendar-check"></i>
                                @else
                                    <i class="fas fa-info-circle"></i>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="font-semibold text-lg mb-1"> {{-- Increased font size --}}
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.New Leave Request') }}
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Leave Status Updated') }}
                                    @else
                                        {{ __('messages.New Notification') }}
                                    @endif
                                </p>
                                <p class="text-sm">
                                    @if ($notification->type == 'App\Notifications\LeaveRequestSubmitted')
                                        {{ __('messages.By') }}
                                        <span
                                            class="font-bold">{{ app()->getLocale() == 'ar' ? $notification->data['employee_name_ar'] : $notification->data['employee_name_en'] }}</span>
                                        ({{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }})
                                        {{ __('messages.from') }} {{ $notification->data['start_date'] }}
                                        {{ __('messages.to') }} {{ $notification->data['end_date'] }}.
                                    @elseif ($notification->type == 'App\Notifications\LeaveRequestStatusUpdated')
                                        {{ __('messages.Your request for') }}
                                        <span
                                            class="font-bold">{{ app()->getLocale() == 'ar' ? $notification->data['leave_type_ar'] : $notification->data['leave_type_en'] }}</span>
                                        ({{ $notification->data['start_date'] }} -
                                        {{ $notification->data['end_date'] }})
                                        {{ __('messages.is now') }} <span
                                            class="font-bold">{{ __('messages.' . ucfirst($notification->data['new_status'])) }}</span>.
                                        @if ($notification->data['new_status'] == 'rejected' && isset($notification->data['rejection_reason']))
                                            <br> <strong>{{ __('messages.Reason') }}:</strong>
                                            {{ $notification->data['rejection_reason'] }}
                                        @endif
                                    @endif
                                </p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs text-gray-500 mb-1">{{ $notification->created_at->diffForHumans() }}
                                </p>
                                @if (!$notification->read_at)
                                    <a href="{{ route('notifications.markAsRead', $notification->id) }}"
                                        class="text-blue-600 hover:underline font-semibold text-sm">{{ __('messages.Mark as Read') }}</a>
                                @else
                                    <span class="text-gray-500 text-sm">{{ __('messages.Read') }} <i
                                            class="fas fa-check-circle ml-1"></i></span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-4">{{ __('messages.No notifications yet.') }}</p>
                    @endforelse

                    <div class="mt-8"> {{-- Increased margin-top for pagination --}}
                        {{ $notifications->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
