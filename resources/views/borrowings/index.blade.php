@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Peminjaman - MechaLend')

@if(auth()->user()->isAdmin())
@section('admin-content')
@else
@section('content')
@endif
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-100">Daftar Peminjaman</h1>
    <p class="text-sm text-slate-400">{{ auth()->user()->isAdmin() ? 'Kelola semua pengajuan peminjaman.' : 'Riwayat peminjaman Anda.' }}</p>
</div>

<div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-800 bg-slate-800/50 text-slate-400">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    @if(auth()->user()->isAdmin())<th class="px-6 py-3">Peminjam</th>@endif
                    <th class="px-6 py-3">Tanggal Pinjam</th>
                    <th class="px-6 py-3">Tanggal Kembali</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($borrowings as $borrowing)
                    <tr>
                        <td class="px-6 py-3 font-mono text-slate-200">#{{ $borrowing->id }}</td>
                        @if(auth()->user()->isAdmin())<td class="px-6 py-3 text-slate-200">{{ $borrowing->user->name }}</td>@endif
                        <td class="px-6 py-3 text-slate-400">{{ $borrowing->borrow_date->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-slate-400">{{ $borrowing->return_date->format('d M Y') }}</td>
                        <td class="px-6 py-3"><x-status-pill :status="$borrowing->status" /></td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('borrowings.show', $borrowing) }}" class="text-cyan-400 hover:text-cyan-300">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="px-6 py-8 text-center text-slate-400">Tidak ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">
        {{ $borrowings->links() }}
    </div>
</div>
@if(auth()->user()->isAdmin())
@endsection
@else
@endsection
@endif
