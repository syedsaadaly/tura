@extends('layouts.admin')
@section('title', 'Process Steps')
@section('page-title', 'Production Process Steps')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- Add Form --}}
    <div class="xl:col-span-2">
        <div class="bg-white border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-700 mb-5">Add New Step</h3>
            <form action="{{ route('admin.process.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Step #</label>
                        <input type="number" name="step_number" min="1" value="{{ old('step_number', $steps->count() + 1) }}" required
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="hidden" name="is_active" value="0"/>
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4"/>
                            Active
                        </label>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Step Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Initial Consultation"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded @error('title') border-red-400 @enderror"/>
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Description *</label>
                    <textarea name="description" rows="4" required placeholder="Describe this step..."
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#0F172A] text-white text-sm font-medium hover:bg-slate-700 transition-colors">
                    Add Step
                </button>
            </form>
        </div>
    </div>

    {{-- Steps List --}}
    <div class="xl:col-span-3 space-y-3">
        @forelse($steps as $step)
        <div class="bg-white border border-slate-200">
            <div class="px-5 py-4 flex items-start gap-4">
                <div class="shrink-0 w-12 h-12 bg-[#0F172A] flex items-center justify-center">
                    <span class="font-black text-lg text-[#D4AF37]">{{ $step->step_number }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <h4 class="font-semibold text-slate-800 text-sm">{{ $step->title }}</h4>
                        <span class="px-2 py-0.5 text-[10px] {{ $step->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $step->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed">{{ Str::limit($step->description, 100) }}</p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <button onclick="editStep({{ $step->id }}, {{ $step->step_number }}, {{ json_encode($step->title) }}, {{ json_encode($step->description) }}, {{ $step->is_active ? 1 : 0 }})"
                            class="px-3 py-1.5 bg-slate-100 text-slate-600 text-xs hover:bg-slate-200 transition-colors">
                        Edit
                    </button>
                    <form action="{{ route('admin.process.destroy', $step) }}" method="POST" onsubmit="return confirm('Delete step {{ $step->step_number }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-500 text-xs hover:bg-red-100 transition-colors">Del</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-slate-200 py-12 text-center text-slate-400 text-sm">
            No steps yet. Add one using the form.
        </div>
        @endforelse
    </div>
</div>

{{-- Edit Modal --}}
<div id="edit-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Edit Step</h3>
        <form id="edit-form" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Step #</label>
                    <input type="number" name="step_number" id="edit-step-num" min="1"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="hidden" name="is_active" value="0"/>
                        <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4"/>
                        Active
                    </label>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Title</label>
                <input type="text" name="title" id="edit-title"
                       class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Description</label>
                <textarea name="description" id="edit-desc" rows="5"
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-2.5 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm">Update Step</button>
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 border border-slate-300 text-slate-600 text-sm">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editStep(id, num, title, desc, active) {
    document.getElementById('edit-modal').classList.remove('hidden');
    document.getElementById('edit-form').action = '/admin/process/' + id;
    document.getElementById('edit-step-num').value = num;
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-desc').value = desc;
    document.getElementById('edit-active').checked = !!active;
}
function closeModal() {
    document.getElementById('edit-modal').classList.add('hidden');
}
</script>
@endpush
