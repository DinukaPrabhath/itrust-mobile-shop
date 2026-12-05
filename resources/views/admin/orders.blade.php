@extends('layouts.admin')
@section('title', 'Orders')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight">Orders</h1>
        <p class="mt-1 text-gray-400">{{ $orders->count() }} total &middot; {{ $orders->where('status','pending')->count() }} awaiting approval</p>
    </div>
    <div class="flex gap-2" id="filters">
        @foreach(['all' => 'All', 'pending' => 'Pending', 'completed' => 'Completed'] as $k => $label)
            <button data-filter="{{ $k }}" class="btn {{ $k === 'all' ? 'btn-light' : 'btn-ghost' }}">{{ $label }}</button>
        @endforeach
    </div>
</div>

<div class="overflow-x-auto surface rounded-2xl">
    <table class="w-full text-sm min-w-[760px]" id="orders-table">
        <thead>
            <tr class="border-b border-white/5">
                <th class="px-5 py-4">Order</th><th class="px-5 py-4">Customer</th><th class="px-5 py-4">Items</th>
                <th class="px-5 py-4">Total</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Placed</th><th class="px-5 py-4"></th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr data-status="{{ $order->status }}" class="align-top border-b border-white/5 last:border-0">
                <td class="px-5 py-4">
                    <div class="font-bold">#{{ $order->id }}</div>
                    @if($order->verification_code)<div class="font-mono text-xs text-gray-500">{{ $order->verification_code }}</div>@endif
                </td>
                <td class="px-5 py-4">
                    <div class="font-semibold">{{ $order->name }}</div>
                    <div class="text-xs text-gray-400">{{ $order->email }}</div>
                    <div class="text-xs text-gray-400">{{ $order->phone }}</div>
                </td>
                <td class="px-5 py-4 text-gray-300">
                    @foreach($order->items as $item)
                        <div>{{ $item->phone->name ?? 'Removed product' }} &times; {{ $item->quantity }}</div>
                    @endforeach
                </td>
                <td class="px-5 py-4 font-semibold whitespace-nowrap">LKR {{ number_format($order->total) }}</td>
                <td class="px-5 py-4">@include('admin.partials.status', ['status' => $order->status])</td>
                <td class="px-5 py-4 text-gray-400 whitespace-nowrap">{{ $order->created_at->format('d M Y') }}<br><span class="text-xs">{{ $order->created_at->format('h:i A') }}</span></td>
                <td class="px-5 py-4 text-right">
                    @if($order->status === 'pending')
                        <form action="{{ route('orders.approve', $order->id) }}" method="POST">@csrf
                            <button type="submit" class="btn btn-green">Approve</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-5 py-16 text-center text-gray-500">No orders found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('#filters [data-filter]').forEach(btn => btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        document.querySelectorAll('#filters [data-filter]').forEach(b => { b.classList.toggle('btn-light', b === btn); b.classList.toggle('btn-ghost', b !== btn); });
        document.querySelectorAll('#orders-table tbody tr[data-status]').forEach(tr => tr.style.display = (f === 'all' || tr.dataset.status === f) ? '' : 'none');
    }));
</script>
@endpush
