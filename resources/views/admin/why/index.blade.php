@extends('layouts.admin')
@section('title', 'Why Choose Us')
@section('page-title', 'Why Choose Us — Cards')

@section('content')

{{-- Edit Modal (declared first so JS can reference it) --}}
<div id="edit-modal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg shadow-2xl">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Edit Card</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Card Title *</label>
                <input type="text" name="title" id="edit-title" required
                       class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
            </div>

            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Description *</label>
                <textarea name="description" id="edit-desc" rows="3" required
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none"></textarea>
            </div>

            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Icon</label>
                <div class="grid grid-cols-4 gap-2" id="edit-icon-grid">
                    @foreach($icons as $key => $icon)
                    <label class="icon-option cursor-pointer border-2 border-transparent rounded p-2 flex flex-col items-center gap-1 hover:border-[#D4AF37] transition-colors has-[:checked]:border-[#D4AF37] has-[:checked]:bg-[#D4AF37]/10">
                        <input type="radio" name="icon_key" value="{{ $key }}" class="sr-only"/>
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon['path'] }}"/>
                        </svg>
                        <span class="text-[9px] text-slate-500 text-center leading-tight">{{ $icon['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="edit-sort"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="hidden" name="is_active" value="0"/>
                        <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4"/>
                        Active (visible on site)
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 py-2.5 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-wide uppercase hover:bg-yellow-400 transition-colors">
                    Update Card
                </button>
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- ── ADD FORM ─────────────────────────────────────────────── --}}
    <div class="xl:col-span-2">
        <div class="bg-white border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-semibold text-slate-700">Add New Card</h3>
                <p class="text-xs text-slate-400 mt-0.5">Max 8 cards recommended</p>
            </div>
            <form action="{{ route('admin.why.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Card Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="e.g. Premium Quality Standards"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded @error('title') border-red-400 @enderror"/>
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Description *</label>
                    <textarea name="description" rows="3" required
                              placeholder="Short description of this advantage..."
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Choose Icon</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($icons as $key => $icon)
                        <label class="cursor-pointer border-2 border-transparent rounded p-2 flex flex-col items-center gap-1 hover:border-[#D4AF37] transition-colors has-[:checked]:border-[#D4AF37] has-[:checked]:bg-[#D4AF37]/10">
                            <input type="radio" name="icon_key" value="{{ $key }}" {{ old('icon_key','quality') === $key ? 'checked' : '' }} class="sr-only"/>
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon['path'] }}"/>
                            </svg>
                            <span class="text-[9px] text-slate-500 text-center leading-tight">{{ $icon['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $items->count() + 1) }}"
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input type="hidden" name="is_active" value="0"/>
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4"/>
                            Active
                        </label>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-[#0F172A] text-white text-sm font-semibold hover:bg-slate-700 transition-colors">
                    Add Card
                </button>
            </form>
        </div>
    </div>

    {{-- ── CARDS LIST ───────────────────────────────────────────── --}}
    <div class="xl:col-span-3">

        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-slate-500">{{ $items->count() }} card(s) — shown as a grid on the website</p>
            <a href="{{ route('home') }}#why-us" target="_blank"
               class="text-xs text-[#D4AF37] hover:underline flex items-center gap-1">
                View on site
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>

        @if($items->isEmpty())
        <div class="bg-white border border-slate-200 py-16 text-center">
            <svg class="w-10 h-10 mx-auto mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            <p class="text-slate-400 text-sm">No cards yet. Add one using the form.</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($items as $item)
            <div class="bg-white border border-slate-200 p-4 hover:border-[#D4AF37]/40 transition-colors group">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        {{-- Icon preview --}}
                        <div class="w-10 h-10 bg-[#0F172A] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item->icon_path }}"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-800 text-sm leading-snug">{{ $item->title }}</h4>
                            <span class="text-[10px] text-slate-400">Sort: {{ $item->sort_order }}</span>
                        </div>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 text-[10px] {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $item->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </div>

                <p class="text-slate-400 text-xs leading-relaxed mb-4">{{ $item->description }}</p>

                <div class="flex gap-2 pt-3 border-t border-slate-100">
                    <button onclick='openEdit({{ $item->id }}, {{ json_encode($item->title) }}, {{ json_encode($item->description) }}, {{ json_encode($item->icon_key) }}, {{ $item->sort_order }}, {{ $item->is_active ? 1 : 0 }})'
                            class="flex-1 text-center py-1.5 bg-slate-100 text-slate-600 text-xs hover:bg-slate-200 transition-colors font-medium">
                        Edit
                    </button>
                    <form action="{{ route('admin.why.destroy', $item) }}" method="POST"
                          onsubmit="return confirm('Delete &quot;{{ addslashes($item->title) }}&quot;?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-4 py-1.5 bg-red-50 text-red-500 text-xs hover:bg-red-100 transition-colors font-medium">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
function openEdit(id, title, desc, iconKey, sort, active) {
    const modal = document.getElementById('edit-modal');
    modal.classList.remove('hidden');
    document.getElementById('edit-form').action = '/admin/why/' + id;
    document.getElementById('edit-title').value  = title;
    document.getElementById('edit-desc').value    = desc;
    document.getElementById('edit-sort').value    = sort;
    document.getElementById('edit-active').checked = !!active;

    // Select correct icon radio
    modal.querySelectorAll('input[name="icon_key"]').forEach(r => {
        r.checked = (r.value === iconKey);
    });
}

function closeModal() {
    document.getElementById('edit-modal').classList.add('hidden');
}

// Close modal on backdrop click
document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endpush
