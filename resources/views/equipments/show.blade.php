@extends('layouts.app')

@section('title', $equipment->name . ' - MechaLend')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
        @if($equipment->imageUrl())
            <img src="{{ $equipment->imageUrl() }}" alt="{{ $equipment->name }}" class="w-full rounded-lg object-cover">
        @else
            <div class="flex h-64 w-full items-center justify-center rounded-lg bg-slate-800">
                <img src="{{ asset('images/placeholder.svg') }}" class="h-32 w-32 opacity-50">
            </div>
        @endif
    </div>
    <div class="space-y-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-100">{{ $equipment->name }}</h1>
            <p class="font-mono text-sm text-slate-500">{{ $equipment->serial_number }}</p>
        </div>
        <x-badge-stock :stock="$equipment->available_stock" />
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between border-b border-slate-800 py-2"><dt class="text-slate-400">Kategori</dt><dd class="text-slate-200">{{ $equipment->category->name }}</dd></div>
            <div class="flex justify-between border-b border-slate-800 py-2"><dt class="text-slate-400">Total Stok</dt><dd class="text-slate-200">{{ $equipment->total_stock }}</dd></div>
            <div class="flex justify-between border-b border-slate-800 py-2"><dt class="text-slate-400">Stok Tersedia</dt><dd class="text-slate-200">{{ $equipment->available_stock }}</dd></div>
        </dl>
        @if(auth()->check() && auth()->user()->isStudent() && $equipment->available_stock > 0)
            <form method="POST" action="{{ route('carts.store') }}">
                @csrf
                <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="rounded-lg bg-cyan-400 px-5 py-2.5 font-semibold text-slate-950 hover:bg-cyan-300">Tambah Keranjang</button>
            </form>
        @endif
        <div class="mt-4">
            <p class="text-xs text-slate-500 mb-2">QR Code Alat</p>
            <img src="{{ route('equipments.qr', $equipment) }}" alt="QR" class="h-32 w-32 rounded-lg border border-slate-700 bg-white p-2">
        </div>
        <a href="{{ route('home') }}" class="inline-block text-sm text-cyan-400 hover:text-cyan-300">&larr; Kembali ke katalog</a>
    </div>
</div>
@endsection
