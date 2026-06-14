@extends('layouts.app')
@section('title', 'TURA Apparel — Premium Apparel Manufacturing Partner')

@push('head')
<style>
/* ── BASE ────────────────────────────────────────────── */
.hero-bg {
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%);
    position: relative; overflow: hidden;
}
.hero-bg::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 70% 50%, rgba(212,175,55,0.10) 0%, transparent 60%);
}
.hero-grid {
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 60px 60px;
}
.gold-line { background: linear-gradient(90deg, #D4AF37, transparent); }

/* ── HERO ANIMATIONS ────────────────────────────────── */
@keyframes heroFadeUp {
    from { opacity:0; transform:translateY(40px); }
    to   { opacity:1; transform:translateY(0); }
}
@keyframes heroPulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(212,175,55,0.4); }
    50%      { box-shadow: 0 0 0 12px rgba(212,175,55,0); }
}
@keyframes bounce {
    0%,100% { transform:translateY(0); }
    50%      { transform:translateY(8px); }
}
@keyframes lineExpand {
    from { width:0; }
    to   { width:var(--line-w, 32px); }
}
@keyframes shimmer {
    0%   { background-position:-200% center; }
    100% { background-position: 200% center; }
}
@keyframes float {
    0%,100% { transform:translateY(0px); }
    50%      { transform:translateY(-12px); }
}
@keyframes ticker {
    0%   { transform:translateX(0); }
    100% { transform:translateX(-50%); }
}

.animate-hero-1 { animation: heroFadeUp .7s ease forwards; }
.animate-hero-2 { animation: heroFadeUp .7s .15s ease forwards; opacity:0; }
.animate-hero-3 { animation: heroFadeUp .7s .3s  ease forwards; opacity:0; }
.animate-hero-4 { animation: heroFadeUp .7s .45s ease forwards; opacity:0; }
.animate-hero-5 { animation: heroFadeUp .7s .6s  ease forwards; opacity:0; }

.hero-line-anim {
    width:0;
    --line-w:32px;
    animation: lineExpand .8s .2s ease forwards;
    display:inline-block;
    height:1px;
    background:#D4AF37;
    vertical-align:middle;
}

.stat-card { transition: transform .3s ease, border-color .3s ease; }
.stat-card:hover { transform: translateY(-4px); border-color: rgba(212,175,55,0.5) !important; }

.scroll-bounce { animation: bounce 2s ease-in-out infinite; }

/* ── SCROLL REVEAL (Intersection Observer) ──────────── */
.reveal {
    opacity:0;
    transform:translateY(36px);
    transition: opacity .65s ease, transform .65s ease;
}
.reveal.from-left  { transform:translateX(-40px); }
.reveal.from-right { transform:translateX(40px); }
.reveal.from-scale { transform:scale(.94); }
.reveal.is-visible {
    opacity:1 !important;
    transform:none !important;
}

/* stagger children */
.stagger > * {
    opacity:0;
    transform:translateY(28px);
    transition: opacity .5s ease, transform .5s ease;
}
.stagger.is-visible > *:nth-child(1) { opacity:1; transform:none; transition-delay:.05s; }
.stagger.is-visible > *:nth-child(2) { opacity:1; transform:none; transition-delay:.12s; }
.stagger.is-visible > *:nth-child(3) { opacity:1; transform:none; transition-delay:.19s; }
.stagger.is-visible > *:nth-child(4) { opacity:1; transform:none; transition-delay:.26s; }
.stagger.is-visible > *:nth-child(5) { opacity:1; transform:none; transition-delay:.33s; }
.stagger.is-visible > *:nth-child(6) { opacity:1; transform:none; transition-delay:.40s; }
.stagger.is-visible > *:nth-child(7) { opacity:1; transform:none; transition-delay:.47s; }
.stagger.is-visible > *:nth-child(8) { opacity:1; transform:none; transition-delay:.54s; }
.stagger.is-visible > *:nth-child(n+9) { opacity:1; transform:none; transition-delay:.60s; }

/* animated gold label line */
.label-line {
    display:inline-block; height:1px; background:#D4AF37;
    width:0; vertical-align:middle;
    transition: width .6s ease;
}
.is-visible .label-line, .label-line.is-visible { width:32px; }

/* ── SERVICE CARDS ─────────────────────────────────── */
.service-card { transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease; }
.service-card:hover { transform:translateY(-6px); box-shadow:0 20px 40px rgba(0,0,0,.4); }
.service-card:hover .service-overlay { opacity:1; }
.service-card:hover img { transform:scale(1.07); }
.service-overlay { transition: opacity .3s ease; }
img { transition: transform .5s ease; }

/* ── PROCESS TIMELINE ──────────────────────────────── */
.process-step {
    opacity:0;
    transform:translateY(30px);
    transition: opacity .6s ease, transform .6s ease;
}
.process-step.is-visible { opacity:1; transform:none; }

.timeline-dot {
    transform:scale(0);
    transition: transform .4s cubic-bezier(.34,1.56,.64,1);
}
.process-step.is-visible .timeline-dot { transform:scale(1); }

/* ── WHY CARDS ─────────────────────────────────────── */
.why-card {
    transition: transform .3s ease, border-color .3s ease, background .3s ease;
}
.why-card:hover { transform:translateY(-4px); border-color:rgba(212,175,55,.5) !important; }

/* ── FAQ ───────────────────────────────────────────── */
.faq-answer { max-height:0; overflow:hidden; transition:max-height .45s ease, padding .3s ease; }
.faq-answer.open { max-height:500px; padding-bottom:1.5rem; }

/* ── CTA BANNER SHIMMER ────────────────────────────── */
.shimmer-btn {
    background: linear-gradient(90deg,#0F172A 40%,#1E293B 50%,#0F172A 60%);
    background-size:200% auto;
    transition: background-position .5s ease;
}
.shimmer-btn:hover { background-position:-100% center; }

/* ── MARQUEE TICKER ────────────────────────────────── */
.ticker-wrap { overflow:hidden; }
.ticker-inner { display:flex; width:max-content; animation:ticker 20s linear infinite; }
.ticker-inner:hover { animation-play-state:paused; }

/* ── FLOATING PARTICLES (hero) ─────────────────────── */
.particle {
    position:absolute; border-radius:50%;
    background:rgba(212,175,55,0.15);
    animation:float var(--dur,6s) var(--delay,0s) ease-in-out infinite;
}
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════ HERO ══ --}}
@php
    $heroBgVideo = $settings['hero_bg_video'] ?? null;
    $heroBgImage = $settings['hero_bg_image'] ?? null;
@endphp
<section class="hero-bg {{ (!$heroBgVideo && !$heroBgImage) ? 'hero-grid' : '' }} min-h-screen flex items-center pt-20"
    @if($heroBgImage && !$heroBgVideo)
        style="background-image:url('{{ asset('storage/'.$heroBgImage) }}');background-size:cover;background-position:center;"
    @endif>

    @if($heroBgImage || $heroBgVideo)
    <div class="absolute inset-0 bg-[#0F172A]/70 z-0"></div>
    @endif

    @if($heroBgVideo)
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
        <source src="{{ asset('storage/'.$heroBgVideo) }}" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-[#0F172A]/65 z-0"></div>
    @endif

    {{-- floating particles (only when no bg media) --}}
    @if(!$heroBgImage && !$heroBgVideo)
    <span class="particle w-64 h-64 top-1/4 right-10 opacity-30" style="--dur:8s;--delay:0s;"></span>
    <span class="particle w-32 h-32 bottom-1/3 right-1/3 opacity-20" style="--dur:6s;--delay:1s;"></span>
    <span class="particle w-16 h-16 top-1/3 left-1/4 opacity-20" style="--dur:7s;--delay:2s;"></span>
    @endif

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- LEFT --}}
            <div>
                <div class="animate-hero-1 flex items-center gap-2 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-6">
                    <span class="hero-line-anim"></span>
                    FBR Registered Manufacturing Unit
                </div>

                <h1 class="animate-hero-2 font-display font-black text-6xl sm:text-7xl lg:text-8xl text-white uppercase leading-none tracking-tight mb-6">
                    {{ $settings['hero_line1'] ?? 'TURA' }}<br>
                    <span class="text-[#D4AF37]">{{ $settings['hero_line2'] ?? 'APPAREL' }}</span>
                </h1>

                <div class="animate-hero-3 h-px gold-line w-32 mb-8" style="animation:lineExpand .8s .3s ease forwards;width:0;--line-w:128px;"></div>

                <p class="animate-hero-3 text-lg text-slate-300 leading-relaxed max-w-xl mb-4">
                    {{ $settings['hero_tagline'] ?? 'Premium Apparel Manufacturing Partner for Brands, Retailers & Distributors' }}
                </p>
                <p class="animate-hero-4 text-sm text-slate-400 leading-relaxed max-w-lg mb-10">
                    Custom sportswear, team jerseys, baby garments, casual wear & private-label clothing — delivered with exceptional quality and competitive pricing.
                </p>

                <div class="animate-hero-5 flex flex-wrap gap-4">
                    <a href="#contact"
                       class="group px-8 py-4 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-[#E8C94B] hover:scale-105 inline-flex items-center gap-2">
                        Get a Free Quote
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#services"
                       class="px-8 py-4 border border-white/30 text-white font-semibold text-sm tracking-widest uppercase hover:border-[#D4AF37] hover:text-[#D4AF37] transition-all duration-300 hover:scale-105">
                        Our Services
                    </a>
                </div>
            </div>

            {{-- RIGHT: stat cards --}}
            <div class="animate-hero-4 grid grid-cols-2 gap-4">
                @foreach([['5+','Product Categories'],['Low','MOQ Options'],['100%','Quality Controlled'],['Global','Export Capability']] as $stat)
                <div class="stat-card bg-white/5 border border-white/10 p-8">
                    <div class="text-4xl font-display font-black text-[#D4AF37] mb-2">{{ $stat[0] }}</div>
                    <div class="text-xs tracking-widest uppercase text-slate-400">{{ $stat[1] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- scroll indicator --}}
        <div class="mt-20 flex flex-col items-center gap-3">
            <div class="flex items-center gap-4 w-full">
                <div class="h-px flex-1 bg-white/10"></div>
                <span class="text-xs tracking-[0.4em] uppercase text-slate-500">Scroll to explore</span>
                <div class="h-px flex-1 bg-white/10"></div>
            </div>
            <div class="scroll-bounce">
                <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ TICKER ══ --}}
@php
$tickerRaw = $settings['ticker_items'] ?? "Custom Apparel\nSportswear\nBaby Garments\nCasual Wear\nPrivate Label\nTeam Jerseys\nGym Wear\nTracksuits\nHoodies\nFBR Registered\nLow MOQ\nGlobal Export\nQuality Assured\nOn-Time Delivery";
$tickerItems = array_filter(array_map('trim', explode("\n", $tickerRaw)));
@endphp
<div class="bg-[#D4AF37] py-3 overflow-hidden">
    <div class="ticker-inner">
        @for($t=0;$t<2;$t++)
        @foreach($tickerItems as $item)
        <span class="inline-flex items-center gap-4 px-6 text-[#0F172A] text-xs font-bold tracking-[0.25em] uppercase whitespace-nowrap">
            <span class="w-1.5 h-1.5 bg-[#0F172A] rounded-full"></span>
            {{ $item }}
        </span>
        @endforeach
        @endfor
    </div>
</div>

{{-- ═══════════════════════════════════════ ABOUT ══ --}}
<section id="about" class="py-24 bg-slate-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

            <div class="reveal from-left">
                <span class="flex items-center gap-2 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                    <span class="label-line"></span>Who We Are
                </span>
                <h2 class="font-display font-black text-5xl sm:text-6xl text-[#0F172A] uppercase leading-none mb-8">
                    Welcome to<br><span class="text-[#D4AF37]">TURA</span> Apparel
                </h2>
                <div class="h-px gold-line w-24 mb-8"></div>
                <p class="text-slate-600 leading-relaxed mb-6">
                    At TURA Apparel, we transform ideas into high-quality apparel products. We are a trusted apparel manufacturing unit (FBR Registered) dedicated to helping brands, retailers, distributors, wholesalers, and entrepreneurs bring their clothing concepts to life.
                </p>
                <p class="text-slate-600 leading-relaxed mb-6">
                    {{ $settings['about_text'] ?? 'We offer flexible manufacturing services, low minimum order quantities (MOQ), premium craftsmanship, and personalized support throughout the production journey.' }}
                </p>
                <div class="bg-[#0F172A] p-6 border-l-4 border-[#D4AF37]">
                    <p class="text-white font-medium italic leading-relaxed">
                        "Our mission: To help businesses create high-quality apparel products with confidence, consistency, and reliability."
                    </p>
                </div>
            </div>

            <div class="reveal from-right">
                <div class="stagger grid grid-cols-2 gap-4">
                    @php
                    $badges = [
                        ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','text'=>'FBR Registered Unit'],
                        ['icon'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064','text'=>'Global Export Ready'],
                        ['icon'=>'M13 10V3L4 14h7v7l9-11h-7z','text'=>'Low MOQ Available'],
                        ['icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z','text'=>'B2B Specialists'],
                    ];
                    @endphp
                    @foreach($badges as $badge)
                    <div class="bg-white border border-slate-200 p-6 hover:border-[#D4AF37] hover:shadow-lg transition-all duration-300 group cursor-default">
                        <div class="w-12 h-12 bg-[#0F172A] flex items-center justify-center mb-4 group-hover:bg-[#D4AF37] transition-colors duration-300">
                            <svg class="w-6 h-6 text-[#D4AF37] group-hover:text-[#0F172A] transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $badge['icon'] }}"/>
                            </svg>
                        </div>
                        <p class="font-semibold text-[#0F172A] text-sm">{{ $badge['text'] }}</p>
                    </div>
                    @endforeach

                    <div class="col-span-2 bg-[#0F172A] p-6">
                        <p class="text-[#D4AF37] text-xs tracking-widest uppercase font-semibold mb-4">We Serve</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Clothing Brands','Retailers','Distributors','Wholesalers','Startups','E-commerce Sellers','Sports Clubs','Corporate Clients'] as $i => $client)
                            <span class="px-3 py-1 border border-white/20 text-slate-300 text-xs hover:border-[#D4AF37] hover:text-[#D4AF37] transition-colors duration-200 cursor-default"
                                  style="transition-delay:{{ $i * 40 }}ms">{{ $client }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ SERVICES ══ --}}
<section id="services" class="py-24 bg-[#0F172A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="reveal text-center mb-16">
            <span class="flex items-center justify-center gap-3 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                <span class="label-line"></span>What We Manufacture<span class="label-line"></span>
            </span>
            <h2 class="font-display font-black text-5xl sm:text-6xl text-white uppercase leading-none">
                Our <span class="text-[#D4AF37]">Services</span>
            </h2>
        </div>

        <div class="stagger grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $service)
            <div class="service-card group relative bg-[#1E293B] border border-white/10 overflow-hidden hover:border-[#D4AF37]/50">
                <div class="relative h-56 overflow-hidden bg-[#0F172A]">
                    @if($service->image_path)
                        <img src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->title }}" class="w-full h-full object-cover"/>
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900">
                            <div class="w-20 h-20 border-2 border-[#D4AF37]/30 flex items-center justify-center">
                                <svg class="w-8 h-8 text-[#D4AF37]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                        </div>
                    @endif
                    <div class="service-overlay absolute inset-0 bg-[#D4AF37]/20 opacity-0"></div>
                    @if($service->price_from)
                    <div class="absolute top-4 right-4 bg-[#D4AF37] px-3 py-1">
                        <span class="text-[#0F172A] text-xs font-bold uppercase tracking-wide">From {{ $service->price_from }}</span>
                    </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-display font-bold text-xl text-white uppercase leading-tight group-hover:text-[#D4AF37] transition-colors duration-300 mb-3">{{ $service->title }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-4">{{ $service->short_description }}</p>
                    @if($service->features && count($service->features))
                    <ul class="space-y-1.5 mb-5">
                        @foreach(array_slice($service->features, 0, 4) as $feature)
                        <li class="flex items-center gap-2 text-xs text-slate-400">
                            <span class="w-1.5 h-1.5 bg-[#D4AF37] rounded-full shrink-0"></span>{{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    @endif
                    <div class="flex items-center justify-between pt-4 border-t border-white/10">
                        @if($service->moq)<span class="text-xs text-slate-500 uppercase tracking-wide">MOQ: {{ $service->moq }}</span>@endif
                        <a href="#contact" class="text-[#D4AF37] text-xs uppercase tracking-widest font-semibold hover:underline ml-auto group-hover:translate-x-1 transition-transform duration-300 inline-block">Get Quote →</a>
                    </div>
                </div>
            </div>
            @empty
            @php
            $staticServices = [
                ['title'=>'Custom Apparel Manufacturing','desc'=>'Garments according to your specifications, designs, measurements, and branding requirements.','features'=>['Custom Designs','Precise Measurements','Brand Integration','All Fabrics']],
                ['title'=>'Sportswear Manufacturing','desc'=>'Team Jerseys, Football, Cricket, Basketball uniforms, Training Wear, Gym Wear, Activewear.','features'=>['Football Jerseys','Cricket Uniforms','Basketball Kits','Training Wear']],
                ['title'=>'Baby Garments Manufacturing','desc'=>'Comfortable and high-quality baby apparel crafted with premium, infant-safe materials.','features'=>['Baby Rompers','Baby T-Shirts','Baby Sets','Custom Collections']],
                ['title'=>'Casual & Fashion Apparel','desc'=>'T-Shirts, Polo Shirts, Hoodies, Sweatshirts, Tracksuits, Shorts, Joggers & Fashion Wear.','features'=>['T-Shirts & Polos','Hoodies & Sweatshirts','Tracksuits & Joggers','Custom Collections']],
                ['title'=>'Private Label Manufacturing','desc'=>'Launch your own brand with custom labels, hang tags, packaging & brand identity integration.','features'=>['Custom Labels','Hang Tags','Packaging','Brand Integration']],
            ];
            @endphp
            @foreach($staticServices as $s)
            <div class="service-card group relative bg-[#1E293B] border border-white/10 overflow-hidden hover:border-[#D4AF37]/50">
                <div class="h-56 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                    <div class="w-20 h-20 border-2 border-[#D4AF37]/30 flex items-center justify-center group-hover:border-[#D4AF37] transition-colors duration-300">
                        <svg class="w-8 h-8 text-[#D4AF37]/50 group-hover:text-[#D4AF37] transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-display font-bold text-xl text-white uppercase mb-3 group-hover:text-[#D4AF37] transition-colors duration-300">{{ $s['title'] }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-4">{{ $s['desc'] }}</p>
                    <ul class="space-y-1.5 mb-5">
                        @foreach($s['features'] as $f)
                        <li class="flex items-center gap-2 text-xs text-slate-400"><span class="w-1.5 h-1.5 bg-[#D4AF37] rounded-full"></span>{{ $f }}</li>
                        @endforeach
                    </ul>
                    <div class="pt-4 border-t border-white/10 text-right">
                        <a href="#contact" class="text-[#D4AF37] text-xs uppercase tracking-widest font-semibold hover:underline group-hover:translate-x-1 transition-transform duration-300 inline-block">Get Quote →</a>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>

        <div class="reveal mt-12 text-center">
            <a href="#contact" class="group inline-flex items-center gap-3 px-10 py-4 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-[#E8C94B] transition-all duration-300 hover:scale-105">
                Discuss Your Manufacturing Requirements
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ PROCESS ══ --}}
<section id="process" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="reveal text-center mb-20">
            <span class="flex items-center justify-center gap-3 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                <span class="label-line"></span>Transparent & Structured<span class="label-line"></span>
            </span>
            <h2 class="font-display font-black text-5xl sm:text-6xl text-[#0F172A] uppercase leading-none">
                How Our <span class="text-[#D4AF37]">Process</span> Works
            </h2>
        </div>

        @php
        $defaultSteps = [
            ['step'=>1,'title'=>'Initial Consultation','desc'=>'Contact our team and share requirements: Product Type, Design, Fabric Preferences, Quantity, Target Market, and Delivery Timeline.'],
            ['step'=>2,'title'=>'Sample Development','desc'=>'We prepare a sample for your review — evaluating Fabric Quality, Stitching, Measurements, Design Accuracy. Production begins only after your approval.'],
            ['step'=>3,'title'=>'Order Confirmation','desc'=>'Once the sample is approved, we finalize Pricing, Production Schedule, Payment Terms, and Delivery Requirements.'],
            ['step'=>4,'title'=>'Advance Payment','desc'=>'To secure production and manage material procurement, an advance payment is required based on mutual agreement between both parties.'],
            ['step'=>5,'title'=>'Production','desc'=>'Our skilled manufacturing team begins production according to approved specifications under strict quality standards.'],
            ['step'=>6,'title'=>'Quality Control','desc'=>'Every order undergoes thorough quality inspection before shipment for consistency and complete customer satisfaction.'],
            ['step'=>7,'title'=>'Delivery & Shipping','desc'=>'We deliver locally and internationally through reliable logistics partners, ensuring safe and on-time delivery.'],
        ];
        $steps = $processSteps->count() ? $processSteps : collect($defaultSteps);
        @endphp

        <div class="relative">
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-[#D4AF37] via-slate-200 to-transparent -translate-x-1/2"></div>
            <div class="space-y-12">
                @foreach($steps as $index => $step)
                @php $isEven = $index % 2 === 1; @endphp
                <div class="process-step relative grid grid-cols-1 lg:grid-cols-2 gap-8 items-center"
                     style="transition-delay:{{ $index * 80 }}ms">
                    <div class="{{ $isEven ? 'lg:order-2' : '' }}">
                        <div class="bg-slate-50 border border-slate-200 p-8 hover:border-[#D4AF37] hover:shadow-xl transition-all duration-300 group">
                            <div class="flex items-start gap-4">
                                <div class="shrink-0 w-14 h-14 bg-[#0F172A] flex items-center justify-center group-hover:bg-[#D4AF37] transition-colors duration-300">
                                    <span class="font-display font-black text-xl text-[#D4AF37] group-hover:text-[#0F172A] transition-colors duration-300">
                                        {{ is_array($step) ? $step['step'] : $step->step_number }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="font-display font-bold text-xl text-[#0F172A] uppercase mb-2">
                                        {{ is_array($step) ? $step['title'] : $step->title }}
                                    </h3>
                                    <p class="text-slate-500 text-sm leading-relaxed">
                                        {{ is_array($step) ? $step['desc'] : $step->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:flex absolute left-1/2 -translate-x-1/2 z-10 items-center justify-center">
                        <div class="timeline-dot w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-white shadow-lg"></div>
                    </div>
                    <div class="{{ $isEven ? 'lg:order-1' : '' }}"></div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="reveal mt-16 text-center">
            <a href="#contact"
               class="group inline-flex items-center gap-3 px-10 py-4 border-2 border-[#0F172A] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-[#0F172A] hover:text-white transition-all duration-300 hover:scale-105">
                Start Your Project Today
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ WHY US ══ --}}
<section id="why-us" class="py-24 bg-[#0F172A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-start">

            <div class="reveal from-left">
                <span class="flex items-center gap-2 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                    <span class="label-line"></span>Our Advantage
                </span>
                <h2 class="font-display font-black text-5xl sm:text-6xl text-white uppercase leading-none mb-8">
                    Why Choose<br><span class="text-[#D4AF37]">TURA</span><br>Apparel?
                </h2>
                <div class="h-px gold-line w-24 mb-8"></div>
                <p class="text-slate-400 leading-relaxed mb-8">
                    At TURA Apparel, we believe successful products are built through quality, trust, and strong collaboration. Every garment reflects our commitment to craftsmanship, precision, and customer satisfaction.
                </p>
                <blockquote class="border-l-4 border-[#D4AF37] pl-6 text-white font-medium italic text-lg leading-relaxed">
                    "We do not simply produce apparel — we help businesses build brands."
                </blockquote>
            </div>

            <div class="stagger grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($whyItems as $item)
                <div class="why-card bg-[#1E293B] border border-white/10 p-6">
                    <div class="w-10 h-10 bg-[#D4AF37]/10 flex items-center justify-center mb-4 transition-colors duration-300">
                        <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item->icon_path }}"/>
                        </svg>
                    </div>
                    <h4 class="text-white font-semibold text-sm mb-1">{{ $item->title }}</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">{{ $item->description }}</p>
                </div>
                @empty
                {{-- fallback if DB empty --}}
                @foreach([['Premium Quality Standards','Apparel that meets international quality expectations'],['Flexible Production','Both small and large runs accommodated'],['Low MOQ Options','Ideal for startups and growing brands'],['Competitive Pricing','Excellent value without compromising quality'],['Reliable Communication','Available throughout your project'],['On-Time Delivery','We understand and respect deadlines'],['International Export','Serving clients worldwide'],['Customer-Focused','Your success is our priority']] as [$t,$d])
                <div class="why-card bg-[#1E293B] border border-white/10 p-6">
                    <div class="w-10 h-10 bg-[#D4AF37]/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="text-white font-semibold text-sm mb-1">{{ $t }}</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">{{ $d }}</p>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ CTA ══ --}}
<section class="py-20 bg-[#D4AF37] overflow-hidden">
    <div class="reveal from-scale max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display font-black text-4xl sm:text-5xl text-[#0F172A] uppercase mb-4">
            {{ $settings['cta_heading'] ?? "Let's Build Something Great Together" }}
        </h2>
        <p class="text-[#0F172A]/70 max-w-2xl mx-auto mb-8 text-sm">
            {{ $settings['cta_subtext'] ?? 'Whether you need sportswear, baby garments, custom clothing, or private-label production — TURA Apparel is ready to bring your vision to life.' }}
        </p>
        <a href="#contact"
           class="shimmer-btn group inline-flex items-center gap-3 px-10 py-4 text-white font-semibold text-sm tracking-widest uppercase transition-all duration-300 hover:scale-105">
            Start Your Project
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════ FAQ ══ --}}
<section id="faq" class="py-24 bg-slate-50 overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="reveal text-center mb-16">
            <span class="flex items-center justify-center gap-3 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                <span class="label-line"></span>Common Questions<span class="label-line"></span>
            </span>
            <h2 class="font-display font-black text-5xl sm:text-6xl text-[#0F172A] uppercase leading-none">
                Frequently Asked<br><span class="text-[#D4AF37]">Questions</span>
            </h2>
        </div>

        @php
        $defaultFaqs = [
            ['question'=>'Do you provide samples before bulk production?','answer'=>'Yes. We develop samples for client approval before starting mass production. This allows you to evaluate fabric quality, stitching standards, measurements, design accuracy, and overall product appearance before committing to full production.'],
            ['question'=>'Can you manufacture custom designs?','answer'=>'Absolutely. We specialize in custom apparel manufacturing based on client requirements. You can provide your own designs, patterns, and measurements, or our team can assist in developing them according to your vision.'],
            ['question'=>'Do you export internationally?','answer'=>'Yes. We serve both local and international clients and offer worldwide shipping options through reliable logistics partners to ensure safe and timely delivery to any destination.'],
            ['question'=>'What is your minimum order quantity?','answer'=>'MOQ depends on the product type and manufacturing requirements. We offer low MOQ options ideal for startups and growing brands. Please contact us to discuss your specific project requirements and get a tailored quote.'],
            ['question'=>'Can you manufacture private-label products?','answer'=>'Yes. We offer complete private-label manufacturing solutions for clothing brands, including custom labels, hang tags, packaging, brand identity integration, and custom product development to help you launch your own clothing line.'],
        ];
        $faqItems = $faqs->count() ? $faqs : collect($defaultFaqs);
        @endphp

        <div class="stagger space-y-3" id="faq-accordion">
            @foreach($faqItems as $faq)
            <div class="faq-item bg-white border border-slate-200 hover:border-[#D4AF37]/40 transition-colors duration-300">
                <button class="faq-trigger w-full flex items-center justify-between p-6 text-left" onclick="toggleFaq(this)">
                    <span class="font-semibold text-[#0F172A] pr-4 text-sm sm:text-base">
                        {{ is_array($faq) ? $faq['question'] : $faq->question }}
                    </span>
                    <span class="faq-icon shrink-0 w-7 h-7 bg-[#0F172A] flex items-center justify-center text-[#D4AF37] font-bold text-xl leading-none select-none transition-all duration-300">+</span>
                </button>
                <div class="faq-answer px-6">
                    <p class="text-slate-500 text-sm leading-relaxed">
                        {{ is_array($faq) ? $faq['answer'] : $faq->answer }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════ CONTACT ══ --}}
<section id="contact" class="py-24 bg-[#0F172A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="reveal text-center mb-16">
            <span class="flex items-center justify-center gap-3 text-[#D4AF37] text-xs tracking-[0.35em] uppercase font-semibold mb-5">
                <span class="label-line"></span>Get In Touch<span class="label-line"></span>
            </span>
            <h2 class="font-display font-black text-5xl sm:text-6xl text-white uppercase leading-none">
                Contact <span class="text-[#D4AF37]">Us</span>
            </h2>
            <p class="mt-4 text-slate-400 max-w-xl mx-auto text-sm">
                Ready to discuss your project? Reach out and our team will respond within 24 hours.
            </p>
        </div>

        @if(session('success'))
        <div class="mb-8 max-w-2xl mx-auto bg-green-500/10 border border-green-500/30 p-4 text-green-400 text-sm text-center">{{ session('success') }}</div>
        @endif
        @if(session('order_success'))
        <div class="mb-8 max-w-2xl mx-auto bg-green-500/10 border border-green-500/30 p-4 text-green-400 text-sm text-center">{{ session('order_success') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="reveal from-left">
                <h3 class="font-display font-bold text-2xl text-white uppercase mb-2">General Inquiry</h3>
                <div class="h-px gold-line w-20 mb-8"></div>
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="name" placeholder="Your Name *" value="{{ old('name') }}"
                                   class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('name') border-red-500 @enderror"/>
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email Address *" value="{{ old('email') }}"
                                   class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('email') border-red-500 @enderror"/>
                            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="tel" name="phone" placeholder="Phone Number" value="{{ old('phone') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                        <input type="text" name="company" placeholder="Company / Brand" value="{{ old('company') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                    </div>
                    <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}"
                           class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                    <div>
                        <textarea name="message" rows="5" placeholder="Your Message *"
                                  class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full py-4 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-[#E8C94B] hover:scale-[1.02] transition-all duration-300">
                        Send Message
                    </button>
                </form>
            </div>

            <div class="reveal from-right">
                <h3 class="font-display font-bold text-2xl text-white uppercase mb-2">Bulk Order Request</h3>
                <div class="h-px gold-line w-20 mb-8"></div>
                <form action="{{ route('bulk-order.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="name" placeholder="Your Name *" value="{{ old('name') }}"
                                   class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('name') border-red-500 @enderror"/>
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email Address *" value="{{ old('email') }}"
                                   class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('email') border-red-500 @enderror"/>
                            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="tel" name="phone" placeholder="Phone / WhatsApp" value="{{ old('phone') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                        <input type="text" name="company" placeholder="Company / Brand" value="{{ old('company') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <select name="product_type" class="w-full bg-[#1E293B] border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('product_type') border-red-500 @enderror">
                                <option value="">Select Product Type *</option>
                                <option value="Custom Apparel" {{ old('product_type')=='Custom Apparel'?'selected':'' }}>Custom Apparel</option>
                                <option value="Sportswear"     {{ old('product_type')=='Sportswear'?'selected':'' }}>Sportswear / Jerseys</option>
                                <option value="Baby Garments"  {{ old('product_type')=='Baby Garments'?'selected':'' }}>Baby Garments</option>
                                <option value="Casual Wear"    {{ old('product_type')=='Casual Wear'?'selected':'' }}>Casual / Fashion Wear</option>
                                <option value="Private Label"  {{ old('product_type')=='Private Label'?'selected':'' }}>Private Label</option>
                                <option value="Other"          {{ old('product_type')=='Other'?'selected':'' }}>Other</option>
                            </select>
                            @error('product_type')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="text" name="quantity" placeholder="Estimated Quantity *" value="{{ old('quantity') }}"
                                   class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors @error('quantity') border-red-500 @enderror"/>
                            @error('quantity')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="fabric_preference" placeholder="Fabric Preference" value="{{ old('fabric_preference') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                        <input type="text" name="delivery_timeline" placeholder="Delivery Timeline" value="{{ old('delivery_timeline') }}"
                               class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                    </div>
                    <textarea name="design_details" rows="4" placeholder="Design Details / Special Requirements"
                              class="w-full bg-[#1E293B] border border-white/10 text-white placeholder-slate-500 px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors resize-none">{{ old('design_details') }}</textarea>
                    <button type="submit" class="w-full py-4 border-2 border-[#D4AF37] text-[#D4AF37] font-semibold text-sm tracking-widest uppercase hover:bg-[#D4AF37] hover:text-[#0F172A] hover:scale-[1.02] transition-all duration-300">
                        Submit Bulk Order Request
                    </button>
                </form>
            </div>
        </div>

        <div class="stagger mt-16 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @if(!empty($settings['contact_email']))
            <a href="mailto:{{ $settings['contact_email'] }}" class="flex items-center gap-4 bg-[#1E293B] border border-white/10 p-6 hover:border-[#D4AF37]/40 hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-12 h-12 bg-[#D4AF37]/10 flex items-center justify-center shrink-0 group-hover:bg-[#D4AF37]/20 transition-colors duration-300">
                    <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Email</p><p class="text-white text-sm">{{ $settings['contact_email'] }}</p></div>
            </a>
            @endif
            @if(!empty($settings['contact_phone']))
            <a href="tel:{{ $settings['contact_phone'] }}" class="flex items-center gap-4 bg-[#1E293B] border border-white/10 p-6 hover:border-[#D4AF37]/40 hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-12 h-12 bg-[#D4AF37]/10 flex items-center justify-center shrink-0 group-hover:bg-[#D4AF37]/20 transition-colors duration-300">
                    <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Phone / WhatsApp</p><p class="text-white text-sm">{{ $settings['contact_phone'] }}</p></div>
            </a>
            @endif
            <div class="flex items-center gap-4 bg-[#1E293B] border border-white/10 p-6 hover:border-[#D4AF37]/40 hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Location</p><p class="text-white text-sm">{{ $settings['contact_address'] ?? 'Pakistan — Local & International' }}</p></div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
/* ── INTERSECTION OBSERVER (replay on re-scroll) ─── */
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            entry.target.querySelectorAll('.label-line').forEach(l => l.classList.add('is-visible'));
        } else {
            entry.target.classList.remove('is-visible');
            entry.target.querySelectorAll('.label-line').forEach(l => l.classList.remove('is-visible'));
        }
    });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal, .stagger').forEach(el => revealObserver.observe(el));

/* process steps */
const stepObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        } else {
            entry.target.classList.remove('is-visible');
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll('.process-step').forEach(el => stepObserver.observe(el));

/* ── FAQ ─────────────────────────────────────────── */
function toggleFaq(trigger) {
    const item   = trigger.closest('.faq-item');
    const answer = item.querySelector('.faq-answer');
    const icon   = trigger.querySelector('.faq-icon');
    const isOpen = answer.classList.contains('open');

    document.querySelectorAll('.faq-answer.open').forEach(el => el.classList.remove('open'));
    document.querySelectorAll('.faq-icon').forEach(el => {
        el.textContent = '+';
        el.style.background = '#0F172A';
        el.style.color = '#D4AF37';
    });

    if (!isOpen) {
        answer.classList.add('open');
        icon.textContent = '×';
        icon.style.background = '#D4AF37';
        icon.style.color = '#0F172A';
    }
}

/* ── NAVBAR SCROLL EFFECT ────────────────────────── */
window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (window.scrollY > 60) {
        nav?.classList.add('shadow-lg');
    } else {
        nav?.classList.remove('shadow-lg');
    }
}, { passive: true });
</script>
@endpush
