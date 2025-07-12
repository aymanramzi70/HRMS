<div x-data="{ assignUserAccount: {{ old('assign_user_account', isset($employee) && $employee->user_id ? 'true' : 'false') }} }">
    <div class="mt-6 flex items-center">
        <input type="checkbox" id="assign_user_account" name="assign_user_account" x-model="assignUserAccount"
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
        <label for="assign_user_account"
            class="ml-2 text-sm text-gray-900">{{ __('messages.Create User Account for Employee') }}</label>
        <x-input-error class="ml-4" :messages="$errors->get('assign_user_account')" />
    </div>

    <template x-if="assignUserAccount">
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- User Email --}}
            <div>
                <x-input-label for="user_email" :value="__('messages.User Account Email')" />
                <x-text-input id="user_email" class="block mt-1 w-full" type="email" name="user_email"
                    :value="old('user_email', $employee->user->email ?? '')" />
                <p class="mt-1 text-sm text-gray-600">{{ __('messages.Leave empty to use employee\'s main email.') }}
                </p>
                <x-input-error :messages="$errors->get('user_email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="__('messages.Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                    autocomplete="new-password" />
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('messages.Minimum 8 characters. Leave empty to auto-generate.') }}</p>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" :value="__('messages.Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>
    </template>
</div>
