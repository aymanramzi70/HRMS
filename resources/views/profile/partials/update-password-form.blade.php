<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('messages.Update Password') }} {{-- Using messages.Update Password --}}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('messages.Ensure your account is using a long, random password to stay secure.') }}
            {{-- Using messages.key --}}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('messages.Current Password')" /> {{-- Using messages.Current Password --}}
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('messages.New Password')" /> {{-- Using messages.New Password --}}
            <x-text-input id="update_password_password" name="password" type="password"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('messages.Confirm Password')" /> {{-- Using messages.Confirm Password --}}
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 mt-6"> {{-- Increased margin-top for consistency with other forms --}}
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700"> {{-- Changed button color --}}
                <i class="fas fa-save mr-2"></i> {{ __('messages.Save') }}
            </x-primary-button> {{-- Using messages.Save --}}

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('messages.Saved.') }}</p> {{-- Using messages.Saved. --}}
            @endif
        </div>
    </form>
</section>
