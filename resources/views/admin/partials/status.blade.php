@php
    $cls = match($status) {
        'completed' => 'bg-green-500/15 text-green-400 border-green-500/30',
        'pending'   => 'bg-yellow-500/15 text-yellow-400 border-yellow-500/30',
        'cancelled' => 'bg-red-500/15 text-red-400 border-red-500/30',
        default     => 'bg-gray-500/15 text-gray-300 border-gray-500/30',
    };
@endphp
<span class="px-2.5 py-1 text-xs font-semibold border rounded-full {{ $cls }}">{{ ucfirst($status) }}</span>
