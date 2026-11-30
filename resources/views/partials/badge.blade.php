{{-- Pemakaian: @include('partials.badge', ['status' => 'menunggu']) --}}
@php
    $warna = [
        'aktif' => 'bg-green-100 text-green-700 bg-green-600',
        'selesai' => 'bg-green-100 text-green-700 bg-green-600',
        'menunggu' => 'bg-amber-100 text-amber-700 bg-amber-600',
        'dikonfirmasi' => 'bg-blue-100 text-blue-700 bg-blue-600',
        'nonaktif' => 'bg-red-100 text-red-700 bg-red-600',
        'batal' => 'bg-red-100 text-red-700 bg-red-600',
    ][$status] ?? 'bg-slate-100 text-slate-600 bg-slate-500';
    [$bg, $teks, $titik] = explode(' ', $warna);
@endphp
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-bold uppercase {{ $bg }} {{ $teks }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $titik }}"></span>{{ $status }}
</span>
