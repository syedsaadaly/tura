@extends('layouts.admin')
@section('title', 'Services')
@section('page-title', 'Services Management')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">{{ $services->count() }} service(s) total</p>
    <a href="{{ route('admin.services.create') }}" class="px-5 py-2.5 bg-[#0F172A] text-white text-sm font-medium hover:bg-slate-700 transition-colors inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Service
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($services as $service)
    <div class="bg-white border border-slate-200 overflow-hidden">
        @if($service->image_path)
        <img src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->title }}" class="w-full h-40 object-cover"/>
        @else
        <div class="w-full h-40 bg-slate-100 flex items-center justify-center">
            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        @endif
        <div class="p-4">
            <div class="flex items-start justify-between mb-2">
                <h3 class="font-semibold text-slate-800 text-sm leading-snug flex-1">{{ $service->title }}</h3>
                <span class="ml-2 shrink-0 px-2 py-0.5 text-xs {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mb-3 line-clamp-2">{{ $service->short_description }}</p>
            @if($service->price_from || $service->moq)
            <div class="flex gap-3 text-xs text-slate-500 mb-3">
                @if($service->price_from)<span>From: {{ $service->price_from }}</span>@endif
                @if($service->moq)<span>MOQ: {{ $service->moq }}</span>@endif
            </div>
            @endif
            <div class="flex gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.services.edit', $service) }}" class="flex-1 text-center py-1.5 bg-slate-100 text-slate-600 text-xs hover:bg-slate-200 transition-colors">Edit</a>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-1.5 bg-red-50 text-red-500 text-xs hover:bg-red-100 transition-colors">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-slate-400">
        <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
        No services yet. <a href="{{ route('admin.services.create') }}" class="text-[#D4AF37] hover:underline">Add one</a>.
    </div>
    @endforelse
</div>
@endsection
