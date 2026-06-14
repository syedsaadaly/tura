@extends('layouts.admin')
@section('title', 'View Inquiry')
@section('page-title', 'Inquiry Detail')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white border border-slate-200 p-6 mb-4">
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Name</p><p class="font-medium text-slate-800">{{ $inquiry->name }}</p></div>
            <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Email</p><a href="mailto:{{ $inquiry->email }}" class="text-blue-500 hover:underline">{{ $inquiry->email }}</a></div>
            @if($inquiry->phone)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Phone</p><p class="text-slate-700">{{ $inquiry->phone }}</p></div>@endif
            @if($inquiry->company)<div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Company</p><p class="text-slate-700">{{ $inquiry->company }}</p></div>@endif
            @if($inquiry->subject)<div class="col-span-2"><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Subject</p><p class="text-slate-700">{{ $inquiry->subject }}</p></div>@endif
            <div><p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Received</p><p class="text-slate-700">{{ $inquiry->created_at->format('d M Y, H:i') }}</p></div>
        </div>
        <div>
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Message</p>
            <div class="bg-slate-50 border border-slate-100 p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $inquiry->message }}</div>
        </div>
    </div>
    <div class="flex gap-3">
        <a href="mailto:{{ $inquiry->email }}" class="px-6 py-2.5 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm">Reply via Email</a>
        <a href="{{ route('admin.inquiries.index') }}" class="px-6 py-2.5 border border-slate-300 text-slate-600 text-sm">Back to List</a>
        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete?')" class="ml-auto">
            @csrf @method('DELETE')
            <button type="submit" class="px-6 py-2.5 border border-red-200 text-red-500 text-sm hover:bg-red-50">Delete</button>
        </form>
    </div>
</div>
@endsection
