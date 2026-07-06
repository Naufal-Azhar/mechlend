@extends('layouts.admin')

@section('title', 'Dashboard Admin - MechaLend')

@section('admin-content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-100">Dashboard Admin</h1>
    <p class="text-sm text-slate-400">Ringkasan sistem peminjaman hari ini.</p>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 reveal">
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
        <p class="text-sm text-slate-400">Pending Approval</p>
        <p class="mt-2 text-3xl font-bold text-amber-400">{{ $stats['pending'] }}</p>
    </div>
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
        <p class="text-sm text-slate-400">Sedang Dipinjam</p>
        <p class="mt-2 text-3xl font-bold text-emerald-400">{{ $stats['approved'] }}</p>
    </div>
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
        <p class="text-sm text-slate-400">Total Alat</p>
        <p class="mt-2 text-3xl font-bold text-cyan-400">{{ $stats['total_equipments'] }}</p>
    </div>
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
        <p class="text-sm text-slate-400">Stok Menipis</p>
        <p class="mt-2 text-3xl font-bold text-rose-400">{{ $stats['low_stock'] }}</p>
    </div>
</div>

<div class="mt-8 rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h2 class="mb-4 text-lg font-semibold text-slate-100">Peminjaman Terbaru</h2>
    <div class="mt-8 rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h2 class="mb-4 text-lg font-semibold text-slate-100">Grafik Peminjaman per Bulan</h2>
    <div id="chart"></div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var data = @json($chartData->map(fn($d) => ['x' => $d->month, 'y' => $d->total]));
    new ApexCharts(document.querySelector('#chart'), {
        chart: { type: 'bar', height: 300, toolbar: { show: false }, foreColor: '#94a3b8', background: 'transparent' },
        series: [{ name: 'Peminjaman', data: data }],
        xaxis: { type: 'category', labels: { style: { colors: '#64748b' } } },
        yaxis: { labels: { style: { colors: '#64748b' } } },
        grid: { borderColor: '#1e293b' },
        theme: { mode: 'dark' },
        dataLabels: { enabled: false },
        colors: ['#22d3ee'],
    }).render();
});
</script>
@endpush
@if($recent->isEmpty())
        <p class="text-sm text-slate-400">Belum ada pengajuan.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 text-slate-400">
                    <tr>
                        <th class="pb-3">Peminjam</th>
                        <th class="pb-3">Tanggal</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($recent as $borrowing)
                        <tr>
                            <td class="py-3 text-slate-200">{{ $borrowing->user->name }}</td>
                            <td class="py-3 text-slate-400">{{ $borrowing->borrow_date->format('d M Y') }}</td>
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
