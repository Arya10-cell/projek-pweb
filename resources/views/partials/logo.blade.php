{{--
    Logo AntriNik: kartu nomor antrean (tiket bertakik) yang dilalui garis detak jantung,
    diakhiri titik hijau "giliran dipanggil".
    Pakai: @include('partials.logo', ['size' => 'w-10 h-10'])
--}}
@php $uid = 'lg' . substr(md5(uniqid('', true)), 0, 6); @endphp
<svg class="{{ $size ?? 'w-10 h-10' }} shrink-0" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo AntriNik">
    <defs>
        <linearGradient id="{{ $uid }}-bg" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
            <stop stop-color="#8fb0ff"/>
            <stop offset="1" stop-color="#3f63e0"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}-line" x1="8" y1="24" x2="40" y2="24" gradientUnits="userSpaceOnUse">
            <stop stop-color="#ffffff" stop-opacity=".75"/>
            <stop offset="1" stop-color="#ffffff"/>
        </linearGradient>
    </defs>

    {{-- Tiket antrean dengan takik di kiri & kanan --}}
    <path d="M12 4h24a8 8 0 0 1 8 8v8a4 4 0 0 0 0 8v8a8 8 0 0 1-8 8H12a8 8 0 0 1-8-8v-8a4 4 0 0 0 0-8v-8a8 8 0 0 1 8-8Z"
          fill="url(#{{ $uid }}-bg)"/>
    {{-- Garis putus perforasi tiket --}}
    <path d="M14 9v3M14 36v3" stroke="#fff" stroke-opacity=".45" stroke-width="2" stroke-linecap="round"/>

    {{-- Garis detak jantung (EKG) --}}
    <path d="M10.5 25h5l2.5-6 4.5 13 4-17 3 10h4.5"
          stroke="url(#{{ $uid }}-line)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>

    {{-- Titik "giliran dipanggil" --}}
    <circle cx="37" cy="25" r="3.6" fill="#34d399" stroke="#fff" stroke-width="1.8"/>
</svg>
