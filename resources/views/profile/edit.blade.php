<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> {{-- space-y-6 for consistent vertical spacing --}}

            {{-- Flash Messages (moved to top for better visibility) --}}
            @if (session('status'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                    <p class="font-bold">{{ __('messages.Success!') }}</p>
                    <p>{{ session('status') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                    <p class="font-bold">{{ __('messages.Error!') }}</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow-xl sm:rounded-lg"> {{-- Use shadow-xl for consistent card styling --}}
                <div class="max-w-xl">
                    {{-- Include Profile Information Form --}}
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow-xl sm:rounded-lg"> {{-- Use shadow-xl --}}
                <div class="max-w-xl">
                    {{-- Include Update Password Form --}}
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Employee Information Section --}}
            @if ($employee)
                {{-- Only show if employee data exists --}}
                <div class="p-4 sm:p-8 bg-white shadow-xl sm:rounded-lg"> {{-- Use shadow-xl --}}
                    <div class="max-w-xl">
                        {{-- Include Update Employee Information Form --}}
                        @include('profile.partials.update-employee-information-form')
                    </div>
                </div>
            @endif

            {{-- Delete User Section (already commented out or removed as per previous instructions) --}}
            {{--
            <div class="p-4 sm:p-8 bg-white shadow-xl sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            --}}
        </div>
    </div>
</x-app-layout>
