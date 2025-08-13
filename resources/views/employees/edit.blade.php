<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.Edit Employee') }}: <span class="text-indigo-600">{{ $employee->first_name_en }}
                {{ $employee->last_name_en }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900">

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

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Employee Details') }}</h3>

                    <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.Personal & Employment Information') }}</h4>
                            @include('employees.partials.form', [
                                'employee' => $employee,
                                'departments' => $departments,
                                'designations' => $designations,
                            ])
                        </div>

                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50">
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.User Account Information') }}</h4>
                            @include('employees.partials.user-account-form', ['employee' => $employee])
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-4 bg-indigo-600 hover:bg-indigo-700">
                                <i class="fas fa-save mr-2"></i> {{ __('messages.Update Employee') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
