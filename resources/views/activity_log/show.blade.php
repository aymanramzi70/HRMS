<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Activity Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg"> {{-- Shadow-xl for overall card --}}
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Activity Log Entry Details') }}
                    </h3>

                    {{-- Main Activity Details Section --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                        {{-- Card-like styling for sections --}}
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Description') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->description }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Log Name') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->log_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Event') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->event }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject Type') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->subject_type ? class_basename($activity->subject_type) : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject ID') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->subject_id ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->causer ? $activity->causer->name : __('messages.System') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer ID') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->causer_id ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Date') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                    {{-- قسم الخصائص المحسن --}}
                    <div class="mt-6 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Properties') }}</h4>
                        @if ($activity->properties->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                                @foreach ($activity->properties as $key => $value)
                                    <div>
                                        <p class="font-medium text-gray-700">
                                            {{ ucwords(str_replace('_', ' ', $key)) }}:</p>
                                        <p class="mt-1 text-gray-900">
                                            @if (is_array($value))
                                                <pre class="bg-gray-100 p-2 rounded-md text-sm overflow-auto font-mono text-left" dir="ltr">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> {{-- Added text-left and dir=ltr for JSON --}}
                                            @else
                                                {{ $value }}
                                            @endif
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">{{ __('messages.No additional properties for this activity.') }}
                            </p>
                        @endif
                    </div>

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <a href="{{ route('activity-logs.index') }}">
                            <x-primary-button class="bg-gray-600 hover:bg-gray-700">
                                <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to Activity Log') }}
                            </x-primary-button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Activity Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Activity Log Entry Details') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Description') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->description }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Log Name') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->log_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Event') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->event }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject Type') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->subject_type ? class_basename($activity->subject_type) : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Subject ID') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->subject_id ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->causer ? $activity->causer->name : __('messages.System') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Causer ID') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">{{ $activity->causer_id ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ __('messages.Date') }}:</p>
                            <p class="mt-1 text-gray-900 font-semibold">
                                {{ $activity->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 p-6 border rounded-lg shadow-sm bg-gray-50">
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">
                            {{ __('messages.Properties') }}</h4>
                        @if ($activity->properties->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                                @foreach ($activity->properties as $key => $value)
                                    <div>
                                        <p class="font-medium text-gray-700">
                                            {{ ucwords(str_replace('_', ' ', $key)) }}:</p>
                                        <p class="mt-1 text-gray-900">
                                            @if (is_array($value))
                                                <pre class="bg-gray-100 p-2 rounded-md text-sm overflow-auto font-mono">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">{{ __('messages.No additional properties for this activity.') }}
                            </p>
                        @endif
                    </div>

                    <div
                        class="mt-6 flex justify-end space-x-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <a href="{{ route('activity-logs.index') }}">
                            <x-primary-button class="bg-gray-600 hover:bg-gray-700">
                                <i class="fas fa-arrow-left mr-2"></i> {{ __('messages.Back to Activity Log') }}
                            </x-primary-button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
