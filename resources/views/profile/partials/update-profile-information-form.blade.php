<section>
    <h2 class="text-lg font-bold">Profile information</h2>
    <p class="mt-1 text-sm text-gray-400">Update your name and email address.</p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')
        <div>
            <label for="name" class="block mb-1.5 text-sm text-gray-300">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="field">
            @error('name') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="field">
            @error('email') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-gray-300">Your email is unverified.
                    <button form="send-verification" class="underline hover:text-white">Resend verification email</button>
                </p>
            @endif
        </div>
        <button type="submit" class="btn btn-light">Save changes</button>
    </form>
</section>
