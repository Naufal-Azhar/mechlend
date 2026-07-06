@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Detail Peminjaman - MechaLend')

@if(auth()->user()->isAdmin())
@section('admin-content')
@else
@section('content')
@endif
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-100">Detail Peminjaman #{{ $borrowing->id }}</h1>
        <p class="text-sm text-slate-400">{{ $borrowing->user->name }} &bull; {{ $borrowing->user->nim_nidn }}</p>
    </div>
    <x-status-pill :status="$borrowing->status" />
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-4">
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
            <h2 class="mb-4 text-lg font-semibold text-slate-100">Alat yang Dipinjam</h2>
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-800 text-slate-400">
                    <tr>
                        <th class="pb-3">Nama Alat</th>
                        <th class="pb-3">Nomor Seri</th>
                        <th class="pb-3 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($borrowing->equipments as $equipment)
                        <tr>
                            <td class="py-3 text-slate-200">{{ $equipment->name }}</td>
                            <td class="py-3 font-mono text-slate-500">{{ $equipment->serial_number }}</td>
                            <td class="py-3 text-right text-slate-200">{{ $equipment->pivot->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-4">
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <h2 class="mb-3 text-lg font-semibold text-slate-100">Informasi</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-400">Tanggal Pinjam</dt><dd class="text-slate-200">{{ $borrowing->borrow_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Tanggal Kembali</dt><dd class="text-slate-200">{{ $borrowing->return_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Keperluan</dt><dd class="text-slate-200">{{ $borrowing->notes ?? '-' }}</dd></div>
            </dl>
            <a href="{{ route('borrowings.pdf', $borrowing) }}" class="mt-3 block rounded-lg border border-slate-700 px-4 py-2 text-center text-sm text-slate-300 hover:bg-slate-800">
                Cetak PDF
            </a>
        </div>

        @if(auth()->user()->isAdmin() && in_array($borrowing->status, ['pending', 'approved']))
            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <h2 class="mb-3 text-lg font-semibold text-slate-100">Aksi Admin</h2>
                <form method="POST" action="{{ route('borrowings.updateStatus', $borrowing) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    @if($borrowing->status === 'pending')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="w-full rounded-lg bg-emerald-400 py-2 text-sm font-semibold text-slate-950 hover:bg-emerald-300">Setujui</button>
                    @endif
                </form>
                <form method="POST" action="{{ route('borrowings.updateStatus', $borrowing) }}" class="mt-3">
                    @csrf
                    @method('PATCH')
                    @if($borrowing->status === 'pending')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="w-full rounded-lg border border-rose-400/30 bg-rose-400/10 py-2 text-sm font-semibold text-rose-400 hover:bg-rose-400/20">Tolak</button>
                    @elseif($borrowing->status === 'approved')
                        <input type="hidden" name="status" value="returned">
                        <button type="submit" class="w-full rounded-lg bg-cyan-400 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Tandai Dikembalikan</button>
                    @endif
                </form>
            </div>
        @endif

        {{-- Review section for student only --}}
        @if(auth()->user()->isStudent() && $borrowing->status === 'returned')
            <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <h2 class="mb-3 text-lg font-semibold text-slate-100">
                    {{ $borrowing->review ? 'Review Anda' : 'Beri Feedback' }}
                </h2>
                @if($borrowing->review)
                    <div class="space-y-2">
                        <div class="flex items-center gap-1">
                            @for($i=1; $i<=5; $i++)
                                <span class="text-lg {{ $i <= $borrowing->review->rating ? 'text-amber-400' : 'text-slate-600' }}">★</span>
                            @endfor
                        </div>
                        <p class="text-sm text-slate-400">{{ $borrowing->review->comment ?? 'Tanpa komentar.' }}</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('reviews.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="borrowing_id" value="{{ $borrowing->id }}">
                        <input type="hidden" name="equipment_id" value="{{ $borrowing->equipments->first()?->id }}">
                        <div>
                            <label class="block text-sm text-slate-300">Rating</label>
                            <div class="mt-1 flex gap-1" x-data="{ rating: 0 }">
                                @for($i=1; $i<=5; $i++)
                                    <button type="button" @click="rating={{$i}}; $refs.rating.value={{$i}}"
                                        class="text-2xl" :class="rating >= {{$i}} ? 'text-amber-400' : 'text-slate-600'">★</button>
                                @endfor
                                <input type="hidden" name="rating" x-ref="rating" value="0" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-slate-300">Komentar</label>
                            <textarea name="comment" rows="3" class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none"></textarea>
                        </div>
                        <button type="submit" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Kirim Review</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@if(auth()->user()->isAdmin())
@endsection
@else
@endsection
@endif
