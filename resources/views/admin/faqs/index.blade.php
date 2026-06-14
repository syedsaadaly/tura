@extends('layouts.admin')
@section('title', 'FAQs')
@section('page-title', 'FAQ Management')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- Add FAQ Form --}}
    <div class="xl:col-span-2">
        <div class="bg-white border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-700 mb-5">Add New FAQ</h3>
            <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Question *</label>
                    <textarea name="question" rows="3" required
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ old('question') }}</textarea>
                    @error('question')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Answer *</label>
                    <textarea name="answer" rows="5" required
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ old('answer') }}</textarea>
                    @error('answer')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    <div class="flex items-end pb-2.5">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="hidden" name="is_active" value="0"/>
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4"/>
                            Active
                        </label>
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#0F172A] text-white text-sm font-medium hover:bg-slate-700 transition-colors">
                    Add FAQ
                </button>
            </form>
        </div>
    </div>

    {{-- FAQ List --}}
    <div class="xl:col-span-3 space-y-3">
        @forelse($faqs as $faq)
        <div class="bg-white border border-slate-200 p-4">
            <div class="flex items-start justify-between gap-4 mb-3">
                <div class="flex-1">
                    <p class="font-medium text-slate-800 text-sm mb-1">{{ $faq->question }}</p>
                    <p class="text-slate-400 text-xs leading-relaxed">{{ Str::limit($faq->answer, 120) }}</p>
                </div>
                <span class="shrink-0 px-2 py-0.5 text-xs {{ $faq->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $faq->is_active ? 'Active' : 'Hidden' }}
                </span>
            </div>
            <div class="flex gap-2 pt-3 border-t border-slate-100">
                <button onclick="editFaq({{ $faq->id }}, {{ json_encode($faq->question) }}, {{ json_encode($faq->answer) }}, {{ $faq->sort_order }}, {{ $faq->is_active ? 1 : 0 }})"
                        class="px-4 py-1.5 bg-slate-100 text-slate-600 text-xs hover:bg-slate-200 transition-colors">
                    Edit
                </button>
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-1.5 bg-red-50 text-red-500 text-xs hover:bg-red-100 transition-colors">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-slate-200 py-12 text-center text-slate-400 text-sm">
            No FAQs yet. Add one using the form.
        </div>
        @endforelse
    </div>
</div>

{{-- Edit Modal --}}
<div id="edit-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Edit FAQ</h3>
        <form id="edit-form" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Question</label>
                <textarea name="question" id="edit-question" rows="3" class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none"></textarea>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Answer</label>
                <textarea name="answer" id="edit-answer" rows="5" class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="edit-sort" class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div class="flex items-end pb-2.5">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="hidden" name="is_active" value="0"/>
                        <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4"/>
                        Active
                    </label>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-2.5 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm">Update FAQ</button>
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 border border-slate-300 text-slate-600 text-sm">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editFaq(id, question, answer, sort, active) {
    document.getElementById('edit-modal').classList.remove('hidden');
    document.getElementById('edit-form').action = '/admin/faqs/' + id;
    document.getElementById('edit-question').value = question;
    document.getElementById('edit-answer').value = answer;
    document.getElementById('edit-sort').value = sort;
    document.getElementById('edit-active').checked = !!active;
}
function closeModal() {
    document.getElementById('edit-modal').classList.add('hidden');
}
</script>
@endpush
