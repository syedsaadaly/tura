@extends('layouts.admin')
@section('title', 'Add Service')
@section('page-title', 'Add New Service')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="bg-white border border-slate-200 p-6 space-y-5">
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Service Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded @error('title') border-red-400 @enderror"/>
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Short Description *</label>
                <textarea name="short_description" rows="3" required
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none @error('short_description') border-red-400 @enderror">{{ old('short_description') }}</textarea>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Full Description</label>
                <textarea name="full_description" rows="5"
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ old('full_description') }}</textarea>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Features (one per line)</label>
                <textarea name="features" rows="5" placeholder="Team Jerseys&#10;Football Jerseys&#10;Cricket Uniforms"
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none font-mono">{{ old('features') }}</textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Price From</label>
                    <input type="text" name="price_from" value="{{ old('price_from') }}" placeholder="e.g. PKR 500"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">MOQ</label>
                    <input type="text" name="moq" value="{{ old('moq') }}" placeholder="e.g. 50 pcs"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Service Image</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
            </div>
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0"/>
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4"/>
                <label for="is_active" class="text-sm text-slate-600">Active (visible on website)</label>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-8 py-3 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-yellow-400 transition-colors">
                Create Service
            </button>
            <a href="{{ route('admin.services.index') }}" class="px-6 py-3 border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition-colors">Cancel</a>
        </div>
    </form>
</div>
@endsection
