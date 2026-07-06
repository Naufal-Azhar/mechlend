@extends('layouts.app')

@section('title', 'Keranjang - MechaLend')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-100">Keranjang Pinjaman</h1>
    <p class="text-sm text-slate-400">Periksa alat yang akan dipinjam sebelum mengajukan.</p>
</div>

@if($carts->isEmpty())
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-12 text-center">
        <p class="text-slate-400">Keranjang kosong. <a href="{{ route('home') }}" class="text-cyan-400 hover:text-cyan-300">Jelajahi katalog</a>.</p>
    </div>
@else
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4">
            @foreach($carts as $cart)
                <div class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-900 p-4">
                    <div>
                        <h3 class="font-semibold text-slate-100">{{ $cart->equipment->name }}</h3>
                        <p class="text-xs text-slate-500">{{ $cart->equipment->serial_number }}</p>
                        <p class="mt-1 text-xs text-slate-400">Stok tersedia: {{ $cart->equipment->available_stock }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <form method="POST" action="{{ route('carts.update', $cart) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->equipment->available_stock }}"
                                class="w-16 rounded-lg border border-slate-700 bg-slate-800 px-2 py-1 text-center text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                            <button type="submit" class="text-xs text-cyan-400 hover:text-cyan-300">Update</button>
                        </form>
                        <form method="POST" action="{{ route('carts.destroy', $cart) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <h2 class="mb-4 text-lg font-semibold text-slate-100">Ajukan Peminjaman</h2>
            <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm text-slate-300">Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" required
                        class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-300">Tanggal Kembali</label>
                    <input type="date" name="return_date" required
                        class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-300">Keperluan</label>
                    <textarea name="notes" rows="3" class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none"></textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-cyan-400 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Ajukan Pinjaman</button>
            </form>
        </div>
    </div>
@endif
@endsection
