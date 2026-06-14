@extends('layouts.admin')
@section('title', 'Contact Inquiries')
@section('page-title', 'Contact Inquiries')

@section('content')
<div class="mb-4 flex gap-3">
    <a href="{{ route('admin.inquiries.index') }}" class="px-4 py-2 text-sm {{ !request('status') ? 'bg-[#0F172A] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">All</a>
    <a href="{{ route('admin.inquiries.index', ['status'=>'unread']) }}" class="px-4 py-2 text-sm {{ request('status')=='unread' ? 'bg-[#0F172A] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Unread</a>
    <a href="{{ route('admin.inquiries.index', ['status'=>'read']) }}" class="px-4 py-2 text-sm {{ request('status')=='read' ? 'bg-[#0F172A] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Read</a>
</div>

<div class="bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden sm:table-cell">Email / Phone</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden md:table-cell">Subject</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden lg:table-cell">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($inquiries as $inquiry)
            <tr class="{{ !$inquiry->is_read ? 'bg-amber-50/30' : '' }} hover:bg-slate-50">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        @if(!$inquiry->is_read)<span class="w-2 h-2 bg-[#D4AF37] rounded-full shrink-0"></span>@endif
                        <div>
                            <p class="font-medium text-slate-800">{{ $inquiry->name }}</p>
                            @if($inquiry->company)<p class="text-xs text-slate-400">{{ $inquiry->company }}</p>@endif
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 hidden sm:table-cell">
                    <p class="text-slate-600">{{ $inquiry->email }}</p>
                    @if($inquiry->phone)<p class="text-xs text-slate-400">{{ $inquiry->phone }}</p>@endif
                </td>
                <td class="px-4 py-3 hidden md:table-cell text-slate-500 text-xs">{{ $inquiry->subject ?: Str::limit($inquiry->message, 40) }}</td>
                <td class="px-4 py-3 hidden lg:table-cell text-slate-400 text-xs">{{ $inquiry->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 text-xs {{ $inquiry->is_read ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-700' }}">
                        {{ $inquiry->is_read ? 'Read' : 'Unread' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-blue-500 text-xs hover:underline">View</a>
                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 text-xs hover:text-red-600">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-12 text-center text-slate-400">No inquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($inquiries->hasPages())
<div class="mt-4">{{ $inquiries->links() }}</div>
@endif
@endsection
