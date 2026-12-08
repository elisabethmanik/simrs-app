@props(['variant' => 'header'])
@php
    // sidebar : logo putih untuk latar navy (sidebar selalu gelap, di tema terang sekalipun)
    // header  : logo biru lengkap dengan nama RS (header publik dan halaman terang)
    // badge   : ikon kotak untuk favicon / ikon kecil
    $adaFile = fn ($path) => file_exists(public_path($path));
    $biru = collect(['images/logo-header.png', 'images/logo-badge.png'])->first($adaFile);
    $putih = collect(['images/logo-header-putih.png', 'images/logo-header.png'])->first($adaFile);
    $badge = collect(['images/logo-badge.png', 'images/logo-header.png'])->first($adaFile);
@endphp
@if($variant === 'sidebar' && $putih)
    <img src="{{ asset($putih) }}" alt="RS Cipta Medika Duby" {{ $attributes->merge(['class' => 'h-10 w-auto']) }}>
@elseif($variant === 'header' && $biru)
    <img src="{{ asset($biru) }}" alt="RS Cipta Medika Duby" {{ $attributes->merge(['class' => 'h-10 w-auto']) }}>
@elseif($badge)
    <img src="{{ asset($badge) }}" alt="RS Cipta Medika Duby" {{ $attributes->merge(['class' => 'h-10 w-auto']) }}>
@else
    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['aria-label' => 'RS Cipta Medika Duby']) }}>
        <rect x="2" y="2" width="44" height="44" rx="14" fill="currentColor" opacity=".12"/>
        <path d="M19 8h10v11h11v10H29v11H19V29H8V19h11V8Z" fill="currentColor"/>
        <path d="M13 24h7l3-5 4 10 3-5h5" fill="none" stroke="#fff" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
@endif
