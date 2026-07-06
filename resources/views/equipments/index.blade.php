@extends('layouts.app')

@section('title', 'Katalog Alat - MechaLend')

@section('content')
<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-100">Katalog Alat</h1>
        <p class="text-sm text-slate-400">Cek ketersediaan alat lab secara real-time.</p>
    </div>
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('equipments.create') }}" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Tambah Alat</a>
    @endif
</div>

<div class="mb-6 flex flex-col gap-3 sm:flex-row">
    <form method="GET" action="{{ route('equipments.index') }}" class="flex flex-1 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor seri..."
            class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
        <select name="category" class="rounded-lg border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Cari</button>
    </form>
</div>

@if($equipments->isEmpty())
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-12 text-center">
        <p class="text-slate-400">Tidak ada alat ditemukan.</p>
    </div>
@else
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 reveal">
        @foreach($equipments as $equipment)
            <x-card-equipment :equipment="$equipment" :admin="auth()->check() && auth()->user()->isAdmin()" />
        @endforeach
    </div>
    <div class="mt-8">
        {{ $equipments->links() }}
    </div>
@endif
@endsection
