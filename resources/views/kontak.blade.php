
{{-- resources/views/kontak.blade.php
     Sesuaikan @extends dan @section dengan layout utama project lo. --}}
@extends('layouts.app')

@section('title', 'Kontak - Nature Eden Gems and Jewelry')

@section('content')
@php
    $svg = fn ($inner, $s = 22) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$inner.'</svg>';

    $icons = [
        'chat'      => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
        'share'     => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/>',
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
        'arrow'     => '<path d="M7 17L17 7M9 7h8v8"/>',
        'pin'       => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>',
        'tiktok'    => '<path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5M14 4c.3 2.3 1.8 3.7 4 4"/>',
        'youtube'   => '<rect x="2.5" y="6" width="19" height="12" rx="4"/><polygon points="10,9.5 15,12 10,14.5" fill="currentColor"/>',
        'whatsapp'  => '<path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6L3 21z"/><path d="M9 9.5c.3 2 2.5 4.2 4.5 4.5l1.2-1.2-2-1-.8.8c-.8-.4-1.6-1.2-2-2l.8-.8-1-2L9 9.5z"/>',
    ];
@endphp

<div class="kt">
    {{-- HERO --}}
    <header class="kt-hero">
        @foreach ([['12%','24%',16,0],['86%','30%',12,1],['28%','74%',10,1.8],['72%','70%',14,.5]] as $sp)
            <svg class="kt-sp" style="left:{{ $sp[0] }};top:{{ $sp[1] }};animation-delay:{{ $sp[3] }}s" width="{{ $sp[2] }}" height="{{ $sp[2] }}" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 0l2 6 6 2-6 2-2 6-2-6-6-2 6-2z" fill="currentColor"/></svg>
        @endforeach
        <p class="kt-eyebrow kt-rv" style="--d:.05s">Kontak</p>
        <h1 class="kt-h1 kt-rv" style="--d:.15s">Hubungi Nature Eden</h1>
        <p class="kt-lead kt-rv" style="--d:.25s">Konsultasi gratis seputar batu permata, memo lab, dan cara ikut lelang. Tim kami siap membantu Anda.</p>
        <span class="kt-pill kt-rv" style="--d:.35s"><span class="kt-dot"></span>{{ $c['status'] }}</span>
    </header>

    <div class="kt-wrap">
        {{-- 3 KOLOM --}}
        <section class="kt-box kt-rv" style="--d:.1s">
            <div class="kt-grid">

                {{-- 01 --}}
                <article class="kt-card kt-rv" style="--d:.2s">
                    <div class="kt-head">
                        <span class="kt-num">01</span>
                        <span class="kt-ico">{!! $svg($icons['chat']) !!}</span>
                        <h2 class="kt-title">Hubungi admin</h2>
                    </div>
                    <p class="kt-desc">Respon tercepat untuk konsultasi batu, cek memo lab, dan klaim pemenang lelang.</p>
                    <a class="kt-row" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
                        <span class="kt-rico">{!! $svg($icons['whatsapp'], 18) !!}</span>
                        <span><b>WhatsApp</b><small>{{ $c['whatsapp_show'] }}</small></span>
                        <span class="kt-arr">{!! $svg($icons['arrow'], 16) !!}</span>
                    </a>
                    <a class="kt-row" href="mailto:{{ $c['email'] }}">
                        <span class="kt-rico">{!! $svg($icons['mail'], 18) !!}</span>
                        <span><b>Email</b><small>{{ $c['email'] }}</small></span>
                        <span class="kt-arr">{!! $svg($icons['arrow'], 16) !!}</span>
                    </a>
                </article>

                {{-- 02 --}}
                <article class="kt-card kt-rv" style="--d:.35s">
                    <div class="kt-head">
                        <span class="kt-num">02</span>
                        <span class="kt-ico">{!! $svg($icons['share']) !!}</span>
                        <h2 class="kt-title">Ikuti kami</h2>
                    </div>
                    <p class="kt-desc">Lihat koleksi terbaru, video 360°, dan jadwal lelang berikutnya.</p>
                    @foreach ($c['socials'] as $s)
                        <a class="kt-row" href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer">
                            <span class="kt-rico">{!! $svg($icons[$s['key']] ?? $icons['share'], 18) !!}</span>
                            <span><b>{{ $s['name'] }}</b><small>{{ $s['handle'] }}</small></span>
                            <span class="kt-arr">{!! $svg($icons['arrow'], 16) !!}</span>
                        </a>
                    @endforeach
                </article>

                {{-- 03 --}}
                <article class="kt-card kt-rv" style="--d:.5s">
                    <div class="kt-head">
                        <span class="kt-num">03</span>
                        <span class="kt-ico">{!! $svg($icons['clock']) !!}</span>
                        <h2 class="kt-title">Jam &amp; lokasi</h2>
                    </div>
                    <p class="kt-desc">Admin membalas pada jam operasional berikut.</p>
                    <ul class="kt-hours">
                        @foreach ($c['hours'] as $h)
                            <li><span>{{ $h[0] }}</span><b>{{ $h[1] }}</b></li>
                        @endforeach
                    </ul>
                    <div class="kt-loc">
                        <span class="kt-rico">{!! $svg($icons['pin'], 18) !!}</span>
                        <span>
                            @foreach ($c['address'] as $line){{ $line }}<br>@endforeach
                            <small>{{ $c['address_note'] }}</small>
                        </span>
                    </div>
                </article>
            </div>
        </section>

        {{-- CTA --}}
        <section class="kt-cta kt-rv" style="--d:.1s">
            <div>
                <p class="kt-eyebrow" style="margin:0 0 6px">Konsultasi gratis</p>
                <h2 class="kt-cta-t">Ada pertanyaan soal batu atau lelang?</h2>
            </div>
            <a class="kt-btn" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
                Konsultasi gratis {!! $svg($icons['whatsapp'], 20) !!}
            </a>
        </section>
    </div>
</div>

<style>
.kt{--g1:#1f4a41;--g2:#2f6b5e;--gold:#c9a85c;--cream:#f5f1e8;--line:#ece7da;--num:#b8803a;--txt:#5b6b66;color:var(--g1)}
.kt *{box-sizing:border-box}
.kt-hero{background:var(--g1);text-align:center;padding:56px 20px 64px;position:relative;overflow:hidden}
.kt-eyebrow{font-size:12px;letter-spacing:.32em;text-transform:uppercase;font-weight:700;color:var(--gold);margin:0 0 12px}
.kt-h1{font-size:clamp(28px,4vw,44px);line-height:1.1;margin:0 0 14px;color:var(--cream);font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.kt-lead{max-width:520px;margin:0 auto 20px;color:#cfe0da;font-size:16px;line-height:1.65}
.kt-pill{display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,.07);border:1px solid rgba(201,168,92,.45);color:#e9d9a6;font-size:13px;padding:8px 16px;border-radius:999px}
.kt-dot{width:8px;height:8px;border-radius:50%;background:#5fd08a;position:relative}
.kt-dot::after{content:"";position:absolute;inset:-4px;border-radius:50%;border:2px solid #5fd08a;animation:kt-ring 1.8s ease-out infinite}
@keyframes kt-ring{0%{transform:scale(.6);opacity:.9}100%{transform:scale(1.6);opacity:0}}
.kt-sp{position:absolute;color:var(--gold);animation:kt-tw 3.2s ease-in-out infinite;pointer-events:none}
@keyframes kt-tw{0%,100%{opacity:0;transform:scale(.3) rotate(0)}50%{opacity:.9;transform:scale(1) rotate(45deg)}}

.kt-wrap{max-width:1200px;margin:0 auto;padding:0 20px 72px}
.kt-box{background:#fff;border:1px solid var(--line);border-radius:32px;padding:28px;margin-top:-34px;position:relative;box-shadow:0 12px 40px rgba(31,74,65,.08)}
.kt-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:20px}
.kt-card{border:1px solid var(--line);border-radius:22px;padding:22px;background:linear-gradient(180deg,#fff,#fbf9f4);display:flex;flex-direction:column;gap:12px;transition:transform .35s,border-color .35s,box-shadow .35s}
.kt-card:hover{transform:translateY(-6px);border-color:var(--gold);box-shadow:0 14px 28px rgba(31,74,65,.10)}
.kt-head{display:flex;align-items:center;gap:12px}
.kt-num{font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:36px;line-height:1;color:var(--num)}
.kt-ico{width:46px;height:46px;border-radius:14px;background:var(--cream);border:1px solid var(--line);color:var(--g2);display:flex;align-items:center;justify-content:center;transition:transform .4s,background .3s,color .3s}
.kt-card:hover .kt-ico{transform:rotate(-8deg) scale(1.08);background:var(--gold);color:var(--g1)}
.kt-title{margin:0;font-size:15px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--g1)}
.kt-desc{margin:0 0 4px;font-size:14.5px;line-height:1.6;color:var(--txt)}

.kt-row{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--line);border-radius:14px;background:#fff;text-decoration:none;color:inherit;transition:transform .25s,border-color .25s,background .25s}
.kt-row:hover{transform:translateX(4px);border-color:var(--gold);background:#fffdf7}
.kt-rico{width:34px;height:34px;flex:0 0 34px;border-radius:10px;background:var(--g2);color:#e9d9a6;display:flex;align-items:center;justify-content:center}
.kt-row b,.kt-hours b{display:block;font-size:13.5px;font-weight:700;color:var(--g1)}
.kt-row small,.kt-loc small{display:block;font-size:13px;color:var(--txt)}
.kt-arr{margin-left:auto;color:var(--gold);transition:transform .25s}
.kt-row:hover .kt-arr{transform:translate(3px,-3px)}

.kt-hours{list-style:none;margin:0;padding:0;border:1px solid var(--line);border-radius:14px;overflow:hidden}
.kt-hours li{display:flex;justify-content:space-between;gap:10px;padding:10px 14px;font-size:13.5px;color:var(--txt)}
.kt-hours li+li{border-top:1px solid var(--line)}
.kt-hours b{display:inline;font-weight:700}
.kt-loc{display:flex;gap:12px;align-items:flex-start;font-size:13.5px;line-height:1.55;color:var(--g1);font-weight:600;margin-top:auto}

.kt-cta{margin-top:24px;background:var(--g1);border-radius:28px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}
.kt-cta-t{margin:0;color:var(--cream);font-size:clamp(20px,2.4vw,26px);font-weight:800;letter-spacing:.03em;text-transform:uppercase}
.kt-btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;gap:10px;background:var(--gold);color:var(--g1);font-weight:800;font-size:14px;letter-spacing:.08em;text-transform:uppercase;text-decoration:none;padding:15px 26px;border-radius:999px;transition:transform .3s,box-shadow .3s}
.kt-btn:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(0,0,0,.25)}
.kt-btn::after{content:"";position:absolute;top:0;left:-60%;width:40%;height:100%;background:rgba(255,255,255,.45);transform:skewX(-20deg);animation:kt-sh 3.4s ease-in-out infinite}
@keyframes kt-sh{0%,55%{left:-60%}100%{left:130%}}

.kt-rv{opacity:0;transform:translateY(24px);transition:opacity .7s ease var(--d,0s),transform .7s ease var(--d,0s)}
.kt-rv.in{opacity:1;transform:none}
.kt-card.kt-rv.in:hover{transform:translateY(-6px);transition-delay:0s}

@media (max-width:640px){.kt-box{padding:16px;border-radius:24px}.kt-cta{padding:22px}}
@media (prefers-reduced-motion:reduce){
.kt-rv{opacity:1;transform:none;transition:none}
.kt-sp,.kt-dot::after,.kt-btn::after{animation:none}
}
</style>
<noscript><style>.kt-rv{opacity:1!important;transform:none!important}</style></noscript>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var els = document.querySelectorAll('.kt-rv');
    if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
        });
    }, { threshold: .15 });
    els.forEach(function (e) { io.observe(e); });
});
</script>
@endsection
