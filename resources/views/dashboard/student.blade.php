@extends('layouts.app')

@section('title', 'Dashboard - MechaLend')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-100">Dashboard Mahasiswa</h1>
    <p class="text-sm text-slate-400">Riwayat peminjaman dan status pengajuan.</p>
</div>

<div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h2 class="mb-4 text-lg font-semibold text-slate-100">Peminjaman Terbaru</h2>
    @if($borrowings->isEmpty())
        <p class="text-sm text-slate-400">Belum ada pengajuan peminjaman.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 text-slate-400">
                    <tr>
                        <th class="pb-3">ID</th>
                        <th class="pb-3">Tanggal Pinjam</th>
                        <th class="pb-3">Tanggal Kembali</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($borrowings as $borrowing)
                        <tr>
                            <td class="py-3 font-mono text-slate-200">#{{ $borrowing->id }}</td>
                            <td class="py-3 text-slate-400">{{ $borrowing->borrow_date->format('d M Y') }}</td>
                            <td class="py-3 text-slate-400">{{ $borrowing->return_date->format('d M Y') }}</td>
                            <td class="py-3"><x-status-pill :status="$borrowing->status" /></td>
                            <td class="py-3 text-right">
                                <a href="{{ route('borrowings.show', $borrowing) }}" class="text-cyan-400 hover:text-cyan-300">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
