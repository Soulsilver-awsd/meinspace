<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="slug" :value="__('Slug (your landing)')" />
            <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $user->slug)" />
            <x-input-error class="mt-2" :messages="$errors->get('slug')" />
            <p class="mt-1 text-sm text-gray-500">Your landing: /{{ $user->slug ?? 'tu-slug' }}</p>
        </div>

        <div>
            <x-input-label for="bio" :value="__('Bio')" />
            <textarea id="bio" name="bio" maxlength="280" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div>
            <x-input-label for="background_id" :value="__('Background')" />
            <select id="background_id" name="background_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">No background (neutral)</option>
                @foreach($backgrounds as $background)
                    <option value="{{ $background->id }}" @selected((int) old('background_id', $user->background_id) === $background->id)>{{ $background->name }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('background_id')" />
        </div>

        <div>
            <x-input-label for="avatar" :value="__('Profile picture')" />
            @if($user->avatar_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('meinspace.avatar_disk', 'avatars'))->url($user->avatar_path) }}" alt="" class="mt-2 h-20 w-20 rounded-full object-cover">
            @endif
            <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-2 block w-full text-sm">
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            <p class="mt-1 text-sm text-gray-500">JPG, PNG or WebP, up to 2 MB (2000×2000 px).</p>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
