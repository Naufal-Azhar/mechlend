@extends('layouts.admin')

@section('title', 'Edit Alat - MechaLend')

@section('admin-content')
<div class="mx-auto max-w-xl rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-slate-100">Edit Alat</h1>
    <form method="POST" action="{{ route('equipments.update', $equipment) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm text-slate-300">Nama Alat</label>
            <input type="text" name="name" value="{{ old('name', $equipment->name) }}" required
                class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-slate-300">Kategori</label>
            <select name="category_id" required class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $equipment->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm text-slate-300">Nomor Seri</label>
            <input type="text" name="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}" required
                class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-slate-300">Total Stok</label>
            <input type="number" name="total_stock" value="{{ old('total_stock', $equipment->total_stock) }}" min="0" required
                class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-slate-300">Foto Alat</label>
            @if($equipment->imageUrl())
                <img src="{{ $equipment->imageUrl() }}" class="mb-2 h-24 w-24 rounded-lg object-cover">
            @endif
            <input type="file" name="image" accept="image/*"
                class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-lg file:border-0 file:bg-slate-800 file:px-4 file:py-2 file:text-slate-200 hover:file:bg-slate-700">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-cyan-400 px-5 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Update</button>
            <a href="{{ route('equipments.index') }}" class="rounded-lg border border-slate-700 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800">Batal</a>
        </div>
    </form>
</div>
@endsection
