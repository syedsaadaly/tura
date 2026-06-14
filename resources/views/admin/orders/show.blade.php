@extends('layouts.admin')
@section('title', 'Order Detail')
@section('page-title', 'Bulk Order Detail')

@section('content')
<div class="max-w-3xl grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-700 mb-4 pb-3 border-b border-slate-100">Client Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Name</p><p class="text-slate-800 font-medium">{{ $order->name }}</p></div>
                <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Email</p><a href="mailto:{{ $order->email }}" class="text-blue-500 hover:underline">{{ $order->email }}</a></div>
                @if($order->phone)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Phone</p><p class="text-slate-700">{{ $order->phone }}</p></div>@endif
                @if($order->company)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Company</p><p class="text-slate-700">{{ $order->company }}</p></div>@endif
            </div>
        </div>
        <div class="bg-white border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-700 mb-4 pb-3 border-b border-slate-100">Order Details</h3>
            <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Product Type</p><p class="text-slate-800 font-medium">{{ $order->product_type }}</p></div>
                <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Quantity</p><p class="text-slate-800">{{ $order->quantity }}</p></div>
                @if($order->fabric_preference)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Fabric</p><p class="text-slate-700">{{ $order->fabric_preference }}</p></div>@endif
                @if($order->delivery_timeline)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Timeline</p><p class="text-slate-700">{{ $order->delivery_timeline }}</p></div>@endif
            </div>
            @if($order->design_details)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Design Details</p>
                <div class="bg-slate-50 border border-slate-100 p-4 text-sm text-slate-700 whitespace-pre-wrap">{{ $order->design_details }}</div>
            </div>
            @endif
        </div>
    </div>
    <div>
        <div class="bg-white border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-700 mb-4">Update Status</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-4">
                @csrf @method('PATCH')
                <select name="status" class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded">
                    @foreach(['new'=>'New','in_review'=>'In Review','quoted'=>'Quoted','confirmed'=>'Confirmed','rejected'=>'Rejected'] as $val => $lbl)
                    <option value="{{ $val }}" {{ $order->status===$val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
                <textarea name="admin_notes" rows="4" placeholder="Internal notes..."
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ $order->admin_notes }}</textarea>
                <button type="submit" class="w-full py-2.5 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm">Update</button>
            </form>
            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="mailto:{{ $order->email }}" class="block w-full text-center py-2.5 bg-[#0F172A] text-white text-sm mb-2">Reply via Email</a>
                <a href="{{ route('admin.orders.index') }}" class="block w-full text-center py-2.5 border border-slate-200 text-slate-600 text-sm">Back to List</a>
            </div>
        </div>
    </div>
</div>
@endsection
