<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Leave Balance') }}: <span
                class="text-indigo-600">{{ $leaveBalance->employee->first_name_en }} ({{ $leaveBalance->year }})</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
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

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Leave Balance Details') }}</h3>

                    <form method="POST" action="{{ route('leave_balances.update', $leaveBalance->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Include Leave Balance Form Partial --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.Balance Information') }}</h4>
                            @include('leave_balances.partials.form', ['leaveBalance' => $leaveBalance])
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-4 bg-indigo-600 hover:bg-indigo-700">
                                <i class="fas fa-save mr-2"></i> {{ __('messages.Update Balance') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
