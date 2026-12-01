@extends('layouts.app')

@section('title', 'Persetujuan Jadwal')

@section('content')
    <div class="max-w-5xl">
        <div class="mb-5">
            <h1 class="text-xl font-bold text-slate-900">Persetujuan jadwal</h1>
            <p class="text-slate-500 mt-1">Jadwal praktik yang dibuat admin untuk Anda. Setujui, atau tolak dengan alasan.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-800 px-4 py-3" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="inline-flex bg-slate-100 rounded-lg p-0.5 mb-4 text-sm">
            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $kode => $label)
                <a href="{{ route('dokter.jadwal.index', ['status' => $kode]) }}"
                   class="px-4 py-1.5 rounded-md font-medium {{ $status === $kode ? 'bg-white text-[#1d3584] shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 text-xs text-slate-400">{{ $hitung[$kode] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Hari</th>
                        <th class="px-4 py-3 font-semibold">Poli</th>
                        <th class="px-4 py-3 font-semibold">Jam</th>
                        <th class="px-4 py-3 font-semibold">Kuota</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarJadwal as $j)
                        @php
                            $warna = [
                                'menunggu'  => 'bg-amber-100 text-amber-800',
                                'disetujui' => 'bg-emerald-100 text-emerald-800',
                                'ditolak'   => 'bg-red-100 text-red-800',
                            ][$j->status_persetujuan] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <tr class="align-top">
                            <td class="px-4 py-3 font-medium">{{ ucfirst($j->hari) }}</td>
                            <td class="px-4 py-3">{{ $j->poli->nama_poli ?? '-' }}</td>
                            <td class="px-4 py-3">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                            <td class="px-4 py-3">{{ $j->kuota_pasien ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warna }}">{{ ucfirst($j->status_persetujuan) }}</span>
                                @if ($j->status_persetujuan === 'ditolak' && $j->alasan_penolakan)
                                    <div class="mt-1 text-xs text-slate-500 max-w-[200px]">{{ $j->alasan_penolakan }}</div>
                                @endif
                                @if ($j->status_persetujuan === 'disetujui' && $j->disetujui_pada)
                                    <div class="mt-1 text-xs text-slate-400">{{ $j->disetujui_pada->format('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($j->status_persetujuan === 'menunggu')
                                    <div class="flex items-start gap-2">
                                        <form method="POST" action="{{ route('dokter.jadwal.setujui', $j->getKey()) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-[#1d3584] hover:bg-[#2d49a3] text-white rounded-lg px-3 py-1.5 text-xs font-semibold">
                                                Setujui
                                            </button>
                                        </form>

                                        <details>
                                            <summary class="cursor-pointer list-none border border-red-200 text-red-600 hover:bg-red-50 rounded-lg px-3 py-1.5 text-xs font-semibold">
                                                Tolak
                                            </summary>
                                            <form method="POST" action="{{ route('dokter.jadwal.tolak', $j->getKey()) }}" class="mt-2 w-64">
                                                @csrf
                                                @method('PATCH')
                                                <textarea name="alasan" rows="3" maxlength="500" required
                                                          placeholder="Alasan penolakan"
                                                          class="w-full border border-slate-300 rounded-lg p-2 text-xs"></textarea>
                                                <button type="submit"
                                                        class="mt-1 bg-red-600 hover:bg-red-700 text-white rounded-lg px-3 py-1.5 text-xs font-semibold">
                                                    Kirim penolakan
                                                </button>
                                            </form>
                                        </details>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                Tidak ada jadwal dengan status {{ $status }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection