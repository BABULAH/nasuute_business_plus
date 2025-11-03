<x-action-section>
    <x-slot name="title">
        <span class="text-lg font-bold text-gray-900">{{ __('Two Factor Authentication') }}</span>
    </x-slot>

    <x-slot name="description">
        <p class="text-gray-600">{{ __('Add additional security to your account using two factor authentication.') }}</p>
    </x-slot>

    <x-slot name="content">
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">
                @if ($this->enabled)
                    @if ($showingConfirmation)
                        {{ __('Finish enabling two factor authentication.') }}
                    @else
                        {{ __('Two factor authentication is enabled.') }}
                    @endif
                @else
                    {{ __('Two factor authentication is not enabled.') }}
                @endif
            </h3>

            <p class="text-sm text-gray-600 mb-4">
                {{ __('When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone\'s Google Authenticator application.') }}
            </p>

            @if ($this->enabled)
                @if ($showingQrCode)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg shadow-sm text-gray-700">
                        <p class="font-medium mb-3">
                            @if ($showingConfirmation)
                                {{ __('To finish enabling two factor authentication, scan the following QR code using your phone\'s authenticator application or enter the setup key and provide the generated OTP code.') }}
                            @else
                                {{ __('Scan the QR code below or enter the setup key in your authenticator app.') }}
                            @endif
                        </p>

                        <div class="flex justify-center mb-4 p-3 bg-white rounded-lg shadow-inner">
                            {!! $this->user->twoFactorQrCodeSvg() !!}
                        </div>

                        <p class="font-mono text-sm text-center bg-gray-100 py-2 rounded">
                            <strong>{{ __('Setup Key') }}:</strong> {{ decrypt($this->user->two_factor_secret) }}
                        </p>

                        @if ($showingConfirmation)
                            <div class="mt-4 flex justify-center">
                                <x-label for="code" value="{{ __('Enter OTP Code') }}" class="mb-1"/>
                                <x-input id="code" type="text" name="code"
                                         class="block w-1/2 rounded-md shadow-sm border-gray-300 focus:ring-green-400 focus:border-green-400"
                                         inputmode="numeric" autofocus autocomplete="one-time-code"
                                         wire:model="code"
                                         wire:keydown.enter="confirmTwoFactorAuthentication" />
                                <x-input-error for="code" class="mt-2" />
                            </div>
                        @endif
                    </div>
                @endif

                @if ($showingRecoveryCodes)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg shadow-sm">
                        <p class="font-semibold text-gray-700 mb-2">
                            {{ __('Store these recovery codes in a secure password manager. They can be used to recover access if your 2FA device is lost.') }}
                        </p>
                        <div class="grid gap-2 grid-cols-2 md:grid-cols-3 mt-2 p-3 bg-gray-100 rounded-lg font-mono text-sm">
                            @foreach (json_decode(decrypt($this->user->two_factor_recovery_codes), true) as $code)
                                <div class="p-2 bg-white rounded shadow text-center">{{ $code }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @if (! $this->enabled)
                    <x-confirms-password wire:then="enableTwoFactorAuthentication">
                        <x-button type="button" class="bg-green-500 hover:bg-green-600 px-6 py-2 rounded-md shadow">
                            {{ __('Enable') }}
                        </x-button>
                    </x-confirms-password>
                @else
                    @if ($showingRecoveryCodes)
                        <x-confirms-password wire:then="regenerateRecoveryCodes">
                            <x-secondary-button class="px-4 py-2 rounded-md shadow hover:bg-gray-200">
                                {{ __('Regenerate Recovery Codes') }}
                            </x-secondary-button>
                        </x-confirms-password>
                    @elseif ($showingConfirmation)
                        <x-confirms-password wire:then="confirmTwoFactorAuthentication">
                            <x-button type="button" class="px-6 py-2 rounded-md shadow bg-green-500 hover:bg-green-600">
                                {{ __('Confirm') }}
                            </x-button>
                        </x-confirms-password>
                    @else
                        <x-confirms-password wire:then="showRecoveryCodes">
                            <x-secondary-button class="px-4 py-2 rounded-md shadow hover:bg-gray-200">
                                {{ __('Show Recovery Codes') }}
                            </x-secondary-button>
                        </x-confirms-password>
                    @endif

                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        @if ($showingConfirmation)
                            <x-secondary-button class="px-4 py-2 rounded-md shadow hover:bg-gray-200">
                                {{ __('Cancel') }}
                            </x-secondary-button>
                        @else
                            <x-danger-button class="px-6 py-2 rounded-md shadow bg-red-500 hover:bg-red-600">
                                {{ __('Disable') }}
                            </x-danger-button>
                        @endif
                    </x-confirms-password>
                @endif
            </div>
        </div>

    </x-slot>
</x-action-section>
