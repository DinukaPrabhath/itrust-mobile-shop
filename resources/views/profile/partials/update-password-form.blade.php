<section>
    <h2 class="text-lg font-bold">Update password</h2>
    <p class="mt-1 text-sm text-gray-400">Use a long, random password to stay secure.</p>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')
        @foreach([['current_password','Current password','current-password'],['password','New password','new-password'],['password_confirmation','Confirm new password','new-password']] as [$name, $label, $ac])
            <div>
                <label for="update_{{ $name }}" class="block mb-1.5 text-sm text-gray-300">{{ $label }}</label>
                <input id="update_{{ $name }}" name="{{ $name }}" type="password" autocomplete="{{ $ac }}" class="field">
                @if($errors->updatePassword->get($name)) <p class="mt-1.5 text-sm text-red-400">{{ $errors->updatePassword->first($name) }}</p> @endif
            </div>
        @endforeach
        <button type="submit" class="btn btn-light">Update password</button>
    </form>
</section>
