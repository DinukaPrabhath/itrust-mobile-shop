<section>
    <h2 class="text-lg font-bold text-red-400">Delete account</h2>
    <p class="mt-1 text-sm text-gray-400">Once deleted, all your data (cart, orders) is permanently removed.</p>
    <button type="button" class="mt-5 btn btn-danger" onclick="document.getElementById('delete-dialog').showModal()">Delete account</button>

    <dialog id="delete-dialog" class="w-full max-w-md p-0 text-white bg-transparent backdrop:bg-black/70" @if($errors->userDeletion->isNotEmpty()) data-open @endif>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-7 space-y-4 surface rounded-2xl">
            @csrf
            @method('delete')
            <h3 class="text-lg font-bold">Delete your account?</h3>
            <p class="text-sm text-gray-400">This cannot be undone. Enter your password to confirm.</p>
            <input type="password" name="password" placeholder="Password" class="field">
            @if($errors->userDeletion->get('password')) <p class="text-sm text-red-400">{{ $errors->userDeletion->first('password') }}</p> @endif
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete account</button>
            </div>
        </form>
    </dialog>
    <script>document.querySelector('#delete-dialog[data-open]')?.showModal();</script>
</section>
