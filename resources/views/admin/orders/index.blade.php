@extends('layouts.admin')
@section('title', 'Bulk Orders')
@section('page-title', 'Bulk Order Requests')

@section('content')
<div class="mb-4 flex flex-wrap gap-2">
    @foreach([''=>'All', 'new'=>'New', 'in_review'=>'In Review', 'quoted'=>'Quoted', 'confirmed'=>'Confirmed', 'rejected'=>'Rejected'] as $val => $label)
    <a href="{{ route('admin.orders.index', $val ? ['status'=>$val] : []) }}"
       class="px-3 py-1.5 text-xs {{ request('status')===$val ? 'bg-[#0F172A] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Client</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden md:table-cell">Product / Qty</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden lg:table-cell">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($orders as $order)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <p class="font-medium text-slate-800">{{ $order->name }}</p>
                    <p class="text-xs text-slate-400">{{ $order->email }}</p>
                    @if($order->company)<p class="text-xs text-slate-400">{{ $order->company }}</p>@endif
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                    <p class="text-slate-700">{{ $order->product_type }}</p>
                    <p class="text-xs text-slate-400">Qty: {{ $order->quantity }}</p>
                </td>
                <td class="px-4 py-3 hidden lg:table-cell text-slate-400 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3">
                    @php $colors = ['new'=>'bg-blue-100 text-blue-700','in_review'=>'bg-amber-100 text-amber-700','quoted'=>'bg-purple-100 text-purple-700','confirmed'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                    <span class="px-2 py-0.5 text-xs {{ $colors[$order->status] ?? '' }}">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-500 text-xs hover:underline">View</a>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 text-xs hover:text-red-600">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400">No order requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($orders->hasPages())
<div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
