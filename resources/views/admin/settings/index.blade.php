<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.General Settings') }}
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

                    <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ __('messages.Manage General Settings') }}</h3>

                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        @method('PUT')

                        {{-- General Settings Section --}}
                        <div class="mb-8 p-6 border rounded-lg shadow-sm bg-gray-50"> {{-- Added styling to the form section --}}
                            <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
                                {{ __('messages.Company Information') }}</h4> {{-- New section title --}}

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Use grid for better layout --}}
                                <div class="mb-4 md:mb-0"> {{-- Adjusted margin for grid context --}}
                                    <x-input-label for="company_name" :value="__('messages.Company Name')" />
                                    <x-text-input id="company_name" name="company_name" type="text"
                                        class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        :value="old('company_name', $settings['company_name']->value ?? '')" />
                                    <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                                </div>

                                <div class="mb-4 md:mb-0">
                                    <x-input-label for="hr_email" :value="__('messages.HR Email')" />
                                    <x-text-input id="hr_email" name="hr_email" type="email"
                                        class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        :value="old('hr_email', $settings['hr_email']->value ?? '')" />
                                    <x-input-error :messages="$errors->get('hr_email')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2"> {{-- Default Leave Days can span two columns if desired --}}
                                    <x-input-label for="default_leave_days" :value="__('messages.Default Annual Leave Days')" />
                                    <x-text-input id="default_leave_days" name="default_leave_days" type="number"
                                        min="0"
                                        class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        :value="old(
                                            'default_leave_days',
                                            $settings['default_leave_days']->value ?? '',
                                        )" />
                                    <x-input-error :messages="$errors->get('default_leave_days')" class="mt-2" />
                                </div>
                            </div>

                            {{-- أضف هنا المزيد من حقول الإعدادات في أقسام مماثلة --}}
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-4 bg-indigo-600 hover:bg-indigo-700"> {{-- Changed button color and added icon --}}
                                <i class="fas fa-save mr-2"></i> {{ __('messages.Update Settings') }}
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
            {{ __('messages.General Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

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

                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('messages.Manage General Settings') }}</h3>

                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <x-input-label for="company_name" :value="__('messages.Company Name')" />
                            <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full"
                                :value="old('company_name', $settings['company_name']->value ?? '')" />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="hr_email" :value="__('messages.HR Email')" />
                            <x-text-input id="hr_email" name="hr_email" type="email" class="mt-1 block w-full"
                                :value="old('hr_email', $settings['hr_email']->value ?? '')" />
                            <x-input-error :messages="$errors->get('hr_email')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="default_leave_days" :value="__('messages.Default Annual Leave Days')" />
                            <x-text-input id="default_leave_days" name="default_leave_days" type="number"
                                min="0" class="mt-1 block w-full" :value="old('default_leave_days', $settings['default_leave_days']->value ?? '')" />
                            <x-input-error :messages="$errors->get('default_leave_days')" class="mt-2" />
                        </div>


                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-4">
                                {{ __('messages.Update Settings') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
