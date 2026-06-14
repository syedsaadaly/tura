@extends('layouts.admin')
@section('title', 'Site Settings')
@section('page-title', 'Site Settings')

@section('content')
@php $allSettings = \App\Models\SiteSetting::all()->keyBy('key'); @endphp

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ══ LEFT COL (main content) ══════════════════════════════════ --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- 1. BRAND & IDENTITY --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#0F172A] flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">Brand & Identity</h3>
                        <p class="text-xs text-slate-400">Logo and favicon shown across the site</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Logo</label>
                            @php $logoVal = $allSettings['logo']->value ?? null; @endphp
                            @if($logoVal)
                            <div class="mb-3 p-3 bg-[#0F172A] inline-block">
                                <img src="{{ asset('storage/'.$logoVal) }}" class="h-10 w-auto" alt="Logo"/>
                            </div><br>
                            @endif
                            <input type="file" name="logo" accept="image/*"
                                   class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
                            <p class="text-xs text-slate-400 mt-1">Recommended: PNG with transparent background</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">Favicon</label>
                            @php $faviconVal = $allSettings['favicon']->value ?? null; @endphp
                            @if($faviconVal)
                            <img src="{{ asset('storage/'.$faviconVal) }}" class="h-8 w-8 mb-3 border border-slate-200 p-0.5" alt="Favicon"/>
                            @endif
                            <input type="file" name="favicon" accept="image/*"
                                   class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
                            <p class="text-xs text-slate-400 mt-1">Recommended: 32×32 or 64×64 ICO/PNG</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. HERO SECTION --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#D4AF37] flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#0F172A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">Hero Section</h3>
                        <p class="text-xs text-slate-400">Full-screen headline area at the top of the homepage</p>
                    </div>
                </div>

                {{-- Live Preview --}}
                <div class="mx-6 mt-5 rounded overflow-hidden border border-slate-200">
                    <div class="bg-[#0F172A] px-6 py-5 relative">
                        <p class="text-[9px] tracking-[0.3em] uppercase text-[#D4AF37] mb-2 flex items-center gap-1">
                            <span class="w-4 h-px bg-[#D4AF37] inline-block"></span>
                            FBR Registered Manufacturing Unit
                        </p>
                        <h2 class="font-black text-3xl text-white uppercase leading-none tracking-tight" id="preview-heading">
                            <span id="preview-line1">{{ $allSettings['hero_line1']->value ?? 'TURA' }}</span><br>
                            <span class="text-[#D4AF37]" id="preview-line2">{{ $allSettings['hero_line2']->value ?? 'APPAREL' }}</span>
                        </h2>
                        <p class="text-slate-400 text-xs mt-2 max-w-xs" id="preview-tagline">
                            {{ $allSettings['hero_tagline']->value ?? 'Premium Apparel Manufacturing Partner...' }}
                        </p>
                        <div class="mt-3 flex gap-2">
                            <span class="px-4 py-1.5 bg-[#D4AF37] text-[#0F172A] text-[10px] font-bold tracking-wide uppercase">Get a Free Quote</span>
                            <span class="px-4 py-1.5 border border-white/30 text-white text-[10px] uppercase tracking-wide">Our Services</span>
                        </div>
                        <span class="absolute top-2 right-3 text-[9px] text-slate-600 uppercase tracking-widest">Live Preview</span>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">
                                Hero Line 1 <span class="normal-case text-slate-400 font-normal">(white text)</span>
                            </label>
                            <p class="text-[10px] text-slate-400 mb-2">e.g. TURA</p>
                            <input type="text" name="settings[hero_line1]"
                                   value="{{ $allSettings['hero_line1']->value ?? '' }}"
                                   placeholder="TURA"
                                   oninput="document.getElementById('preview-line1').textContent=this.value||'TURA'"
                                   class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded font-bold uppercase"/>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">
                                Hero Line 2 <span class="normal-case text-slate-400 font-normal">(gold text)</span>
                            </label>
                            <p class="text-[10px] text-slate-400 mb-2">e.g. APPAREL</p>
                            <input type="text" name="settings[hero_line2]"
                                   value="{{ $allSettings['hero_line2']->value ?? '' }}"
                                   placeholder="APPAREL"
                                   oninput="document.getElementById('preview-line2').textContent=this.value||'APPAREL'"
                                   class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded font-bold uppercase"/>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">
                            Hero Tagline <span class="normal-case text-slate-400 font-normal">(subtitle under heading)</span>
                        </label>
                        <p class="text-[10px] text-slate-400 mb-2">e.g. Premium Apparel Manufacturing Partner for Brands, Retailers & Distributors</p>
                        <input type="text" name="settings[hero_tagline]"
                               value="{{ $allSettings['hero_tagline']->value ?? '' }}"
                               placeholder="Premium Apparel Manufacturing Partner..."
                               oninput="document.getElementById('preview-tagline').textContent=this.value"
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">
                            Hero Sub-Description <span class="normal-case text-slate-400 font-normal">(small text below tagline)</span>
                        </label>
                        <p class="text-[10px] text-slate-400 mb-2">Short supporting text below the main tagline</p>
                        <input type="text" name="settings[hero_sub]"
                               value="{{ $allSettings['hero_sub']->value ?? '' }}"
                               placeholder="Custom sportswear, team jerseys, baby garments..."
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                </div>
            </div>

            {{-- 3. HERO BACKGROUND --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-slate-700 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.88v6.24a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">Hero Background</h3>
                        <p class="text-xs text-slate-400">Video &gt; Image &gt; Default gradient (priority order)</p>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    @php
                        $heroBgImg   = $allSettings['hero_bg_image']->value ?? null;
                        $heroBgVideo = $allSettings['hero_bg_video']->value ?? null;
                    @endphp

                    {{-- BG Image --}}
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">
                            Background Image <span class="normal-case text-slate-400 font-normal">(jpg / png / webp)</span>
                        </label>
                        @if($heroBgImg)
                        <div class="flex items-start gap-4 mb-3">
                            <div class="relative">
                                <img src="{{ asset('storage/'.$heroBgImg) }}" class="h-24 w-40 object-cover border border-slate-200 rounded"/>
                                <span class="absolute top-1 right-1 bg-green-500 text-white text-[10px] px-1.5 py-0.5 rounded">Active</span>
                            </div>
                            <label class="flex items-center gap-2 mt-2 cursor-pointer group">
                                <input type="checkbox" name="delete_hero_bg_image" value="1" class="w-4 h-4"/>
                                <span class="text-xs text-red-500 group-hover:text-red-700">Remove image (use default)</span>
                            </label>
                        </div>
                        @endif
                        <input type="file" name="hero_bg_image" accept="image/*"
                               class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
                    </div>

                    {{-- BG Video --}}
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-2">
                            Background Video <span class="normal-case text-slate-400 font-normal">(mp4 / webm — overrides image)</span>
                        </label>
                        @if($heroBgVideo)
                        <div class="flex items-start gap-4 mb-3">
                            <div class="relative">
                                <video src="{{ asset('storage/'.$heroBgVideo) }}" class="h-24 w-40 object-cover border border-slate-200 rounded" muted></video>
                                <span class="absolute top-1 right-1 bg-blue-500 text-white text-[10px] px-1.5 py-0.5 rounded">Active</span>
                            </div>
                            <label class="flex items-center gap-2 mt-2 cursor-pointer group">
                                <input type="checkbox" name="delete_hero_bg_video" value="1" class="w-4 h-4"/>
                                <span class="text-xs text-red-500 group-hover:text-red-700">Remove video</span>
                            </label>
                        </div>
                        @endif
                        <input type="file" name="hero_bg_video" accept="video/mp4,video/webm"
                               class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:text-xs file:bg-[#0F172A] file:text-white file:border-0 file:cursor-pointer"/>
                    </div>
                </div>
            </div>

            {{-- 4. TICKER SECTION --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-amber-500 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">Ticker / Marquee Strip</h3>
                        <p class="text-xs text-slate-400">Scrolling gold bar below the hero — one item per line</p>
                    </div>
                </div>
                <div class="p-6">
                    {{-- Preview --}}
                    <div class="mb-4 overflow-hidden bg-[#D4AF37] py-2 px-4 text-[#0F172A] text-xs font-bold tracking-widest uppercase truncate">
                        ★ Custom Apparel &nbsp;★ Sportswear &nbsp;★ Baby Garments &nbsp;★ Low MOQ &nbsp;★ Global Export
                    </div>
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">Ticker Items</label>
                    <p class="text-[10px] text-slate-400 mb-2">One item per line. They scroll continuously on the website.</p>
                    <textarea name="settings[ticker_items]" rows="8"
                              placeholder="Custom Apparel&#10;Sportswear&#10;Baby Garments&#10;Casual Wear&#10;Private Label&#10;Team Jerseys&#10;Low MOQ&#10;Global Export"
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none font-mono">{{ $allSettings['ticker_items']->value ?? "Custom Apparel\nSportswear\nBaby Garments\nCasual Wear\nPrivate Label\nTeam Jerseys\nGym Wear\nTracksuits\nHoodies\nFBR Registered\nLow MOQ\nGlobal Export\nQuality Assured\nOn-Time Delivery" }}</textarea>
                </div>
            </div>

            {{-- 5. CTA BANNER SECTION --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#D4AF37] flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#0F172A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">CTA Banner</h3>
                        <p class="text-xs text-slate-400">Gold call-to-action banner between Why Us and FAQ sections</p>
                    </div>
                </div>
                {{-- Preview --}}
                <div class="mx-6 mt-5 bg-[#D4AF37] p-5 text-center">
                    <p class="font-black text-xl text-[#0F172A] uppercase leading-tight" id="cta-preview-heading">
                        {{ $allSettings['cta_heading']->value ?? "Let's Build Something Great Together" }}
                    </p>
                    <p class="text-[#0F172A]/60 text-xs mt-1" id="cta-preview-sub">
                        {{ $allSettings['cta_subtext']->value ?? 'Whether you need sportswear, baby garments...' }}
                    </p>
                    <span class="inline-block mt-3 px-5 py-1.5 bg-[#0F172A] text-white text-xs font-bold uppercase tracking-widest">Start Your Project</span>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">CTA Heading</label>
                        <input type="text" name="settings[cta_heading]"
                               value="{{ $allSettings['cta_heading']->value ?? '' }}"
                               placeholder="Let's Build Something Great Together"
                               oninput="document.getElementById('cta-preview-heading').textContent=this.value||'...'"
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">CTA Sub Text</label>
                        <input type="text" name="settings[cta_subtext]"
                               value="{{ $allSettings['cta_subtext']->value ?? '' }}"
                               placeholder="Whether you need sportswear, baby garments..."
                               oninput="document.getElementById('cta-preview-sub').textContent=this.value"
                               class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                </div>
            </div>

            {{-- 6. WHY CHOOSE US --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-slate-800 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">Why Choose Us — Cards</h3>
                        <p class="text-xs text-slate-400">Edit the 8 reason cards shown in the "Why Choose TURA" section</p>
                    </div>
                </div>
                <div class="p-6">
                    @php
                    $whyDefaults = [
                        ['title'=>'Premium Quality Standards','desc'=>'Apparel that meets international quality expectations'],
                        ['title'=>'Flexible Production','desc'=>'Accommodating both small and large production runs'],
                        ['title'=>'Low MOQ Options','desc'=>'Ideal for startups, growing brands, and distributors'],
                        ['title'=>'Competitive Pricing','desc'=>'Excellent value without compromising on quality'],
                        ['title'=>'Reliable Communication','desc'=>'Available throughout your entire project lifecycle'],
                        ['title'=>'On-Time Delivery','desc'=>'We understand deadlines and deliver accordingly'],
                        ['title'=>'International Export','desc'=>'Serving clients worldwide with global shipping'],
                        ['title'=>'Customer-Focused','desc'=>'Your success is our top priority, always'],
                    ];
                    $whyItems = json_decode($allSettings['why_items']->value ?? '[]', true) ?: $whyDefaults;
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="why-rows">
                        @foreach($whyItems as $i => $item)
                        <div class="border border-slate-200 p-4 bg-slate-50">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="w-6 h-6 bg-[#0F172A] text-[#D4AF37] text-xs font-black flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                                <span class="text-xs text-slate-500 uppercase tracking-wide">Card {{ $i + 1 }}</span>
                            </div>
                            <input type="text" name="why_title[]" value="{{ $item['title'] }}" placeholder="Card Title"
                                   class="w-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] rounded mb-2"/>
                            <input type="text" name="why_desc[]" value="{{ $item['desc'] }}" placeholder="Short description"
                                   class="w-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 7. ABOUT SECTION --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-slate-100 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">About Section</h3>
                        <p class="text-xs text-slate-400">"Welcome to TURA Apparel" section content</p>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">About Us Text</label>
                        <p class="text-[10px] text-slate-400 mb-2">Main paragraph shown in the About section</p>
                        <textarea name="settings[about_text]" rows="5"
                                  placeholder="TURA Apparel is a professional apparel manufacturing unit..."
                                  class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ $allSettings['about_text']->value ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 5. SEO --}}
            <div class="bg-white border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-7 h-7 bg-slate-100 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-700 text-sm">SEO</h3>
                        <p class="text-xs text-slate-400">Search engine meta tags</p>
                    </div>
                </div>
                <div class="p-6">
                    <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">Meta Description</label>
                    <p class="text-[10px] text-slate-400 mb-2">Shown in Google search results — keep under 160 characters</p>
                    <textarea name="settings[meta_description]" rows="3"
                              placeholder="SEO meta description..."
                              class="w-full border border-slate-200 px-3 py-2.5 text-sm focus:outline-none focus:border-[#D4AF37] rounded resize-none">{{ $allSettings['meta_description']->value ?? '' }}</textarea>
                    <p class="text-right text-[10px] text-slate-400 mt-1" id="meta-count">
                        {{ strlen($allSettings['meta_description']->value ?? '') }} / 160
                    </p>
                </div>
            </div>
        </div>

        {{-- ══ RIGHT COL (sidebar) ═══════════════════════════════════════ --}}
        <div class="space-y-6">

            {{-- Save Button --}}
            <button type="submit"
                    class="w-full py-3.5 bg-[#D4AF37] text-[#0F172A] font-bold text-sm tracking-widest uppercase hover:bg-yellow-400 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Save All Settings
            </button>

            {{-- Contact --}}
            <div class="bg-white border border-slate-200">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-700 text-sm">Contact Information</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Shown in footer & contact section</p>
                </div>
                <div class="p-5 space-y-4">
                    @php
                    $contactFields = [
                        ['key'=>'contact_email',   'label'=>'Email Address',    'type'=>'email', 'ph'=>'info@turaapparel.com', 'hint'=>'Shown as clickable mailto link'],
                        ['key'=>'contact_phone',   'label'=>'Phone / WhatsApp', 'type'=>'tel',   'ph'=>'+92 300 0000000',      'hint'=>'Shown as clickable tel link'],
                        ['key'=>'contact_address', 'label'=>'Office Address',   'type'=>'text',  'ph'=>'City, Pakistan',        'hint'=>'Location shown in footer'],
                    ];
                    @endphp
                    @foreach($contactFields as $field)
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide block mb-1">{{ $field['label'] }}</label>
                        <p class="text-[10px] text-slate-400 mb-1.5">{{ $field['hint'] }}</p>
                        <input type="{{ $field['type'] }}" name="settings[{{ $field['key'] }}]"
                               value="{{ $allSettings[$field['key']]->value ?? '' }}"
                               placeholder="{{ $field['ph'] }}"
                               class="w-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Social --}}
            <div class="bg-white border border-slate-200">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-700 text-sm">Social Media Links</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Icons shown in footer</p>
                </div>
                <div class="p-5 space-y-4">
                    @php
                    $socialFields = [
                        ['key'=>'social_whatsapp',  'label'=>'WhatsApp',  'ph'=>'https://wa.me/923000000000', 'color'=>'bg-green-500'],
                        ['key'=>'social_instagram', 'label'=>'Instagram', 'ph'=>'https://instagram.com/...',  'color'=>'bg-pink-500'],
                        ['key'=>'social_linkedin',  'label'=>'LinkedIn',  'ph'=>'https://linkedin.com/...',   'color'=>'bg-blue-600'],
                        ['key'=>'social_facebook',  'label'=>'Facebook',  'ph'=>'https://facebook.com/...',   'color'=>'bg-blue-500'],
                    ];
                    @endphp
                    @foreach($socialFields as $field)
                    <div>
                        <label class="text-xs font-medium text-slate-600 uppercase tracking-wide flex items-center gap-2 mb-1.5">
                            <span class="w-2 h-2 rounded-full {{ $field['color'] }}"></span>
                            {{ $field['label'] }}
                        </label>
                        <input type="url" name="settings[{{ $field['key'] }}]"
                               value="{{ $allSettings[$field['key']]->value ?? '' }}"
                               placeholder="{{ $field['ph'] }}"
                               class="w-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-[#D4AF37] rounded"/>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Save again at bottom --}}
            <button type="submit"
                    class="w-full py-3 bg-[#0F172A] text-white font-semibold text-sm tracking-widest uppercase hover:bg-slate-700 transition-colors">
                Save Settings
            </button>

            {{-- Quick Links --}}
            <div class="bg-slate-50 border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Website Sections</p>
                <div class="space-y-1">
                    @foreach(['home'=>'Homepage','admin.services.index'=>'Services','admin.faqs.index'=>'FAQs','admin.inquiries.index'=>'Inquiries','admin.orders.index'=>'Orders'] as $route => $label)
                    <a href="{{ route($route) }}"
                       class="flex items-center gap-2 text-sm text-slate-500 hover:text-[#D4AF37] transition-colors py-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Meta description character counter
const metaTA = document.querySelector('textarea[name="settings[meta_description]"]');
const metaCount = document.getElementById('meta-count');
if (metaTA && metaCount) {
    metaTA.addEventListener('input', () => {
        const len = metaTA.value.length;
        metaCount.textContent = len + ' / 160';
        metaCount.style.color = len > 160 ? '#ef4444' : '#94a3b8';
    });
}
</script>
@endpush
