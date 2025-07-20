<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('messages.Employee Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('messages.Update your employee\'s profile information.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.employee.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6"> {{-- Use grid for better layout --}}
            {{-- Employee Email --}}
            <div>
                <x-input-label for="employee_email" :value="__('messages.Email')" />
                <x-text-input id="employee_email" name="employee_email" type="email" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    :value="old('employee_email', $employee->email ?? '')" required autofocus autocomplete="email" />
                <x-input-error class="mt-2" :messages="$errors->get('employee_email')" />
            </div>

            {{-- Phone Number --}}
            <div>
                <x-input-label for="phone_number" :value="__('messages.Phone Number')" />
                <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    :value="old('phone_number', $employee->phone_number ?? '')" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
            </div>

            {{-- Address --}}
            <div>
                <x-input-label for="address" :value="__('messages.Address')" />
                <x-text-input id="address" name="address" type="text" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" :value="old('address', $employee->address ?? '')"
                    autocomplete="street-address" />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        </div> {{-- End of grid --}}

        <div class="flex items-center gap-4 mt-6"> {{-- Increased margin-top for consistency --}}
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700"> {{-- Changed button color --}}
                <i class="fas fa-save mr-2"></i> {{ __('messages.Save') }}
            </x-primary-button>

            @if (session('status') === 'employee-profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('messages.Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
