@extends('layouts.admin')

@section('title', 'Edit Kategori - MechaLend')

@section('admin-content')
<div class="mx-auto max-w-xl rounded-xl border border-slate-800 bg-slate-900 p-6">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-slate-100">Edit Kategori</h1>
    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm text-slate-300">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm text-slate-300">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-cyan-400 px-5 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Update</button>
            <a href="{{ route('categories.index') }}" class="rounded-lg border border-slate-700 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800">Batal</a>
        </div>
    </form>
</div>
@endsection
