@extends('layouts.admin')
@section('title', 'Phones')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight">Phones</h1>
        <p class="mt-1 text-gray-400">{{ $phones->count() }} listing{{ $phones->count() == 1 ? '' : 's' }}</p>
    </div>
    <button type="button" onclick="openModal()" class="btn btn-light">+ Add phone</button>
</div>

@if($errors->any())
    <div class="p-4 mb-6 text-sm text-red-300 border rounded-xl bg-red-500/10 border-red-500/30">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="overflow-x-auto surface rounded-2xl">
    <table class="w-full text-sm min-w-[720px]">
        <thead><tr class="border-b border-white/5">
            <th class="px-5 py-4">Phone</th><th class="px-5 py-4">Storage</th><th class="px-5 py-4">Colour</th>
            <th class="px-5 py-4">Price</th><th class="px-5 py-4">Description</th><th class="px-5 py-4"></th>
        </tr></thead>
        <tbody>
        @forelse($phones as $phone)
            <tr class="border-b border-white/5 last:border-0">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/' . $phone->image) }}" alt="" class="object-contain w-14 h-14 p-1 bg-white rounded-lg">
                        <span class="font-semibold">{{ $phone->name }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-300">{{ $phone->storage }}</td>
                <td class="px-5 py-3 text-gray-300 capitalize">{{ $phone->color }}</td>
                <td class="px-5 py-3 font-semibold whitespace-nowrap">LKR {{ number_format($phone->price) }}</td>
                <td class="px-5 py-3 text-gray-400 max-w-xs truncate">{{ $phone->description }}</td>
                <td class="px-5 py-3">
                    <div class="flex justify-end gap-2">
                        <button type="button" class="btn btn-ghost" data-phone="{{ json_encode($phone->only(['id', 'name', 'storage', 'color', 'price', 'description'])) }}" onclick="openModal(JSON.parse(this.dataset.phone))">Edit</button>
                        <form method="POST" action="{{ route('phone.delete', $phone->id) }}" onsubmit="return confirm('Delete {{ addslashes($phone->name) }}? This also removes it from carts and past orders.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-5 py-16 text-center text-gray-500">No phones yet. Add your first one.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Add / Edit modal --}}
<div id="modal" class="fixed inset-0 z-40 items-center justify-center hidden p-4 bg-black/70" onclick="if(event.target===this)closeModal()">
    <form id="phone-form" method="POST" action="{{ route('phone.store') }}" enctype="multipart/form-data" class="w-full max-w-lg p-7 space-y-4 overflow-y-auto max-h-[92vh] surface rounded-2xl shadow-2xl">
        @csrf
        <input type="hidden" name="_method" id="method" value="POST" disabled>
        <h2 id="modal-title" class="text-xl font-bold">Add phone</h2>
        <div><label class="block mb-1 text-sm text-gray-300">Name</label><input class="field" name="name" id="f-name" required></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block mb-1 text-sm text-gray-300">Storage</label><input class="field" name="storage" id="f-storage" placeholder="128 GB" required></div>
            <div><label class="block mb-1 text-sm text-gray-300">Colour</label><input class="field" name="color" id="f-color" required></div>
        </div>
        <div><label class="block mb-1 text-sm text-gray-300">Price (LKR)</label><input class="field" type="number" min="0" step="0.01" name="price" id="f-price" required></div>
        <div><label class="block mb-1 text-sm text-gray-300">Description</label><textarea class="field" rows="3" name="description" id="f-description" required></textarea></div>
        <div>
            <label class="block mb-1 text-sm text-gray-300">Image <span id="img-hint" class="text-gray-500"></span></label>
            <input class="field" type="file" name="image" id="f-image" accept="image/*" required>
        </div>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" class="btn btn-ghost" onclick="closeModal()">Cancel</button>
            <button type="submit" class="btn btn-light" id="submit-btn">Save phone</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('modal'), form = document.getElementById('phone-form');
    function openModal(p) {
        form.reset();
        const editing = !!p;
        form.action = editing ? `{{ url('phone/update') }}/${p.id}` : `{{ route('phone.store') }}`;
        const m = document.getElementById('method');
        m.disabled = !editing; m.value = 'PUT';
        document.getElementById('modal-title').textContent = editing ? 'Edit phone' : 'Add phone';
        document.getElementById('submit-btn').textContent = editing ? 'Update phone' : 'Save phone';
        document.getElementById('f-image').required = !editing;
        document.getElementById('img-hint').textContent = editing ? '(leave empty to keep current)' : '';
        if (editing) ['name','storage','color','price','description'].forEach(k => document.getElementById('f-'+k).value = p[k]);
        modal.classList.remove('hidden'); modal.classList.add('flex');
    }
    function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }
    document.addEventListener('keydown', e => e.key === 'Escape' && closeModal());
</script>
@endpush
