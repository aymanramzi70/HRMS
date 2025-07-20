<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('messages.Profile Information') }} {{-- Using messages.Profile Information --}}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('messages.Update your account\'s profile information and email address.') }} {{-- Using messages.key --}}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('messages.Name')" /> {{-- Using messages.Name --}}
            <x-text-input id="name" name="name" type="text"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('messages.Email')" /> {{-- Using messages.Email --}}
            <x-text-input id="email" name="email" type="email"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('messages.Your email address is unverified.') }} {{-- Using messages.key --}}

                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('messages.Click here to re-send the verification email.') }} {{-- Using messages.key --}}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('messages.A new verification link has been sent to your email address.') }}
                            {{-- Using messages.key --}}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 mt-6"> {{-- Increased margin-top for consistency --}}
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700"> {{-- Changed button color --}}
                <i class="fas fa-save mr-2"></i> {{ __('messages.Save') }} {{-- Using messages.Save --}}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('messages.Saved.') }}</p> {{-- Using messages.Saved. --}}
            @endif
        </div>
    </form>
</section>
