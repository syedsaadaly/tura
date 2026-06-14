@extends('layouts.admin')
@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        <div class="bg-white border border-slate-200 p-6 space-y-5">
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Service Title *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required
                       class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Short Description *</label>
                <textarea name="short_description" rows="3" required
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ old('short_description', $service->short_description) }}</textarea>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Full Description</label>
                <textarea name="full_description" rows="5"
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ old('full_description', $service->full_description) }}</textarea>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Features (one per line)</label>
                <textarea name="features" rows="5"
                          class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none font-mono">{{ old('features', is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Price From</label>
                    <input type="text" name="price_from" value="{{ old('price_from', $service->price_from) }}" placeholder="PKR 500"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">MOQ</label>
                    <input type="text" name="moq" value="{{ old('moq', $service->moq) }}" placeholder="50 pcs"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}"
                           class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Service Image</label>
                @if($service->image_path)
                <div class="mb-3">
                    <img src="{{ asset('storage/'.$service->image_path) }}" class="h-24 object-cover border border-slate-200" alt="Current image"/>
                    <p class="text-xs text-slate-400 mt-1">Current image. Upload a new one to replace it.</p>
                </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
            </div>
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0"/>
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} class="w-4 h-4"/>
                <label for="is_active" class="text-sm text-slate-600">Active (visible on website)</label>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-8 py-3 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-yellow-400 transition-colors">
                Update Service
            </button>
            <a href="{{ route('admin.services.index') }}" class="px-6 py-3 border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition-colors">Cancel</a>
        </div>
    </form>
</div>
@endsection
