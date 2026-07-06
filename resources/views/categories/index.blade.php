@extends('layouts.admin')

@section('title', 'Kategori - MechaLend')

@section('admin-content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-100">Kategori Alat</h1>
        <p class="text-sm text-slate-400">Kelompokkan alat laboratorium.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Tambah Kategori</a>
</div>

<div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-800 bg-slate-800/50 text-slate-400">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Deskripsi</th>
                <th class="px-6 py-3">Jumlah Alat</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse($categories as $category)
                <tr>
                    <td class="px-6 py-3 text-slate-200">{{ $category->name }}</td>
                    <td class="px-6 py-3 text-slate-400">{{ $category->description ? Str::limit($category->description, 60) : '-' }}</td>
                    <td class="px-6 py-3 text-slate-200">{{ $category->equipments_count }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('categories.edit', $category) }}" class="mr-3 text-cyan-400 hover:text-cyan-300">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $categories->links() }}</div>
</div>
@endsection
