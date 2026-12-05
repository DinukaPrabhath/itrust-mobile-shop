<div class="flex flex-col overflow-hidden surface rounded-2xl lift">
    <div class="flex items-center justify-center h-56 p-4 bg-gradient-to-b from-white/5 to-transparent">
        <img src="{{ asset('storage/' . $phone->image) }}" alt="{{ $phone->name }}" loading="lazy" class="object-contain h-full max-w-full">
    </div>
    <div class="flex flex-col flex-1 p-5">
        <h3 class="text-lg font-bold leading-snug">{{ $phone->name }}</h3>
        <div class="flex flex-wrap gap-2 mt-2">
            @if($phone->storage)<span class="px-2.5 py-0.5 text-xs font-medium text-gray-300 rounded-full bg-white/10">{{ strtoupper($phone->storage) }}</span>@endif
            @if($phone->color)<span class="px-2.5 py-0.5 text-xs font-medium text-gray-300 rounded-full bg-white/10 capitalize">{{ $phone->color }}</span>@endif
        </div>
        <p class="mt-3 text-sm text-gray-400 line-clamp-2">{{ $phone->description }}</p>
        <div class="flex items-center justify-between pt-5 mt-auto">
            <span class="text-lg font-extrabold">LKR {{ number_format($phone->price) }}</span>
            <form action="{{ route('cart.add', $phone->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light !py-2 !px-4 text-sm">Add to cart</button>
            </form>
        </div>
    </div>
</div>
