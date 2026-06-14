@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @php
    $statCards = [
        ['label'=>'Total Inquiries',  'value'=>$stats['total_inquiries'],  'color'=>'text-blue-600',   'bg'=>'bg-blue-50',   'icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['label'=>'Unread',           'value'=>$stats['unread_inquiries'], 'color'=>'text-amber-600',  'bg'=>'bg-amber-50',  'icon'=>'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ['label'=>'Total Orders',     'value'=>$stats['total_orders'],     'color'=>'text-emerald-600','bg'=>'bg-emerald-50','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['label'=>'New Orders',       'value'=>$stats['new_orders'],       'color'=>'text-purple-600', 'bg'=>'bg-purple-50', 'icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
        ['label'=>'Total Services',   'value'=>$stats['total_services'],   'color'=>'text-indigo-600', 'bg'=>'bg-indigo-50', 'icon'=>'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
        ['label'=>'Active Services',  'value'=>$stats['active_services'],  'color'=>'text-teal-600',   'bg'=>'bg-teal-50',   'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    @endphp
    @foreach($statCards as $card)
    <div class="bg-white border border-slate-200 p-5">
        <div class="{{ $card['bg'] }} w-10 h-10 flex items-center justify-center mb-3">
            <svg class="w-5 h-5 {{ $card['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
            </svg>
        </div>
        <div class="text-2xl font-bold text-slate-800">{{ $card['value'] }}</div>
        <div class="text-xs text-slate-500 mt-0.5">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    {{-- Recent Inquiries --}}
    <div class="bg-white border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-700">Recent Inquiries</h3>
            <a href="{{ route('admin.inquiries.index') }}" class="text-xs text-[#D4AF37] hover:underline">View all →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentInquiries as $inquiry)
            <div class="px-6 py-4 flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-medium text-sm text-slate-800">{{ $inquiry->name }}</span>
                        @if(!$inquiry->is_read)
                        <span class="w-2 h-2 bg-[#D4AF37] rounded-full shrink-0"></span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-400 truncate">{{ $inquiry->message }}</p>
                </div>
                <div class="shrink-0 text-right">
                    <div class="text-xs text-slate-400">{{ $inquiry->created_at->diffForHumans() }}</div>
                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-xs text-blue-500 hover:underline">View</a>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-slate-400 text-sm">No inquiries yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-700">Recent Bulk Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#D4AF37] hover:underline">View all →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentOrders as $order)
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-sm text-slate-800 truncate">{{ $order->name }}</p>
                    <p class="text-xs text-slate-400">{{ $order->product_type }} · Qty: {{ $order->quantity }}</p>
                </div>
                <div class="shrink-0 text-right">
                    @php
                    $statusColors = ['new'=>'bg-blue-100 text-blue-700','in_review'=>'bg-amber-100 text-amber-700','quoted'=>'bg-purple-100 text-purple-700','confirmed'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700'];
                    @endphp
                    <span class="px-2 py-0.5 text-xs rounded {{ $statusColors[$order->status] ?? '' }}">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span>
                    <div class="text-xs text-slate-400 mt-1">{{ $order->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-slate-400 text-sm">No order requests yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
