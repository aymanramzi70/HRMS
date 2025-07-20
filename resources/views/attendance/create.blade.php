<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Add Attendance Record') }}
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

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Attendance Details') }}</h3>
                    {{-- Added a title for the section --}}

                    <form method="POST" action="{{ route('attendance.store') }}">
                        @csrf

                        {{-- Include Attendance Form Partial --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the partial container --}}
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.Attendance Information') }}</h4>
                            @include('attendance.partials.form', [
                                'attendance' => new \App\Models\Attendance(),
                                'employees' => $employees,
                                // {{-- Make sure $employees is passed from controller --}},
                            ])
                        </div>

                        <div class="flex items-center justify-end mt-6"> {{-- Increased margin-top for button --}}
                            <x-primary-button class="ms-4 bg-blue-600 hover:bg-blue-700"> {{-- Changed button color --}}
                                <i class="fas fa-plus-circle mr-2"></i> {{ __('messages.Add Record') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Add Attendance Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('attendance.store') }}">
                        @csrf

                        @include('attendance.partials.form', [
                            'attendance' => new \App\Models\Attendance(),
                        ])

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('messages.Add Record') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
