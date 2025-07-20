{{-- <div class="mt-6 border-t pt-4">
    <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">{{ __('messages.User Account Information') }}</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <x-input-label for="user_email" :value="__('messages.User Account Email')" />
            <x-text-input id="user_email"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="email" name="user_email" :value="old('user_email', $employee->user->email ?? '')" required />
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.This email will be used for login.') }}</p>
            <x-input-error :messages="$errors->get('user_email')" class="mt-2" />
        </div>


        <div>
            <x-input-label for="password" :value="__('messages.Password')" />
            <x-text-input id="password"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password" autocomplete="new-password" required />
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.Minimum 8 characters.') }}</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('messages.Confirm Password')" />
            <x-text-input id="password_confirmation"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password_confirmation" autocomplete="new-password" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>
</div> --}}
<div class="mt-6 border-t pt-4">
    <h4 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">{{ __('messages.User Account Information') }}</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- User Email --}}
        <div>
            <x-input-label for="user_email" :value="__('messages.User Account Email')" />
            <x-text-input id="user_email"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="email" name="user_email" :value="old('user_email', $employee->user->email ?? '')" required /> {{-- Keep required for email, as it's the login identifier --}}
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.This email will be used for login.') }}</p>
            <x-input-error :messages="$errors->get('user_email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" :value="__('messages.Password')" />
            <x-text-input id="password"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password" autocomplete="new-password" /> {{-- Removed required here --}}
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.Leave empty to keep current password.') }}</p>
            {{-- Changed message --}}
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label for="password_confirmation" :value="__('messages.Confirm Password')" />
            <x-text-input id="password_confirmation"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password" name="password_confirmation" autocomplete="new-password" /> {{-- Removed required here --}}
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>
</div>


{{-- <div class="mt-6 border-t pt-4">
    <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.User Account Information') }}</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="user_email" :value="__('messages.User Account Email')" />
            <x-text-input id="user_email" class="block mt-1 w-full" type="email" name="user_email" :value="old('user_email', $employee->user->email ?? '')"
                required />
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.This email will be used for login.') }}</p>
            <x-input-error :messages="$errors->get('user_email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('messages.Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                autocomplete="new-password" required />
            <p class="mt-1 text-sm text-gray-600">{{ __('messages.Minimum 8 characters.') }}</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('messages.Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" autocomplete="new-password" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>
</div> --}}
