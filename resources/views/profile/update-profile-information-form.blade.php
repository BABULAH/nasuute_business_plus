<x-form-section submit="updateProfileInformation" class="mt-10">

    <x-slot name="title">
        {{ __('Informations sur le profil') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Mettre à jour les informations de profil et l’adresse e-mail de votre compte.') }}
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4 mb-6">
                <input type="file" id="photo" class="hidden"
                       wire:model.live="photo"
                       x-ref="photo"
                       x-on:change="
                            photoName = $refs.photo.files[0].name;
                            const reader = new FileReader();
                            reader.onload = (e) => { photoPreview = e.target.result; };
                            reader.readAsDataURL($refs.photo.files[0]);
                       " />

                <x-label for="photo" value="{{ __('Photo') }}" />

                <div class="mt-2 flex justify-center">
                    <!-- Current Profile Photo -->
                    <template x-if="! photoPreview">
                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                             class="rounded-full w-32 h-32 object-cover border-4 border-gray-200 shadow-lg">
                    </template>

                    <!-- New Profile Photo Preview -->
                    <template x-if="photoPreview">
                        <span class="block w-32 h-32 rounded-full bg-cover bg-center shadow-lg border-4 border-gray-200"
                              x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </template>
                </div>

                <div class="mt-4 flex justify-center gap-2">
                    <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()">
                        {{ __('Select New Photo') }}
                    </x-secondary-button>

                    @if ($this->user->profile_photo_path)
                        <x-secondary-button type="button" wire:click="deleteProfilePhoto">
                            {{ __('Remove Photo') }}
                        </x-secondary-button>
                    @endif
                </div>

                <x-input-error for="photo" class="mt-2 text-center" />
            </div>
        @endif

        <!-- Name -->
        <div class="col-span-6 sm:col-span-4 mb-4">
            <x-label for="name" value="{{ __('Name') }}" />
            <x-input id="name" type="text" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-400 focus:border-green-400" 
                     wire:model="state.name" required autocomplete="name" />
            <x-input-error for="name" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="col-span-6 sm:col-span-4 mb-4">
            <x-label for="email" value="{{ __('Email') }}" />
            <x-input id="email" type="email" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-400 focus:border-green-400" 
                     wire:model="state.email" required autocomplete="username" />
            <x-input-error for="email" class="mt-2" />

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <p class="text-sm mt-2 text-yellow-600 text-center">
                    {{ __('Your email address is unverified.') }}
                    <button type="button" class="underline text-sm hover:text-green-500 focus:outline-none" 
                            wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p class="mt-2 font-medium text-sm text-green-600 text-center">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif
        </div>
    </x-slot>

    <x-slot name="actions">
        <div class="flex justify-center items-center gap-4 mt-4">
            <x-action-message on="saved" class="text-green-600 font-medium">
                {{ __('Saved.') }}
            </x-action-message>

            <x-button wire:loading.attr="disabled" wire:target="photo" class="px-6 py-2 rounded-lg hover:bg-green-600 shadow-md" style="background-color: #3EB489;">
                {{ __('Enregistrer') }}
            </x-button>
        </div>
    </x-slot>

    <style>
        /* Smooth shadow & hover effect for input fields */
        input[type="text"], input[type="email"] {
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, input[type="email"]:focus {
            box-shadow: 0 0 10px rgba(62, 180, 137, 0.4);
        }
    </style>
</x-form-section>
