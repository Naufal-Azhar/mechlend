@php
$admin = $admin ?? false;
@endphp
<div class="group flex flex-col overflow-hidden rounded-xl border border-slate-800 bg-slate-900 transition hover:border-slate-700">
    <div class="aspect-square bg-slate-800">
        @if($equipment->imageUrl())
            <img src="{{ $equipment->imageUrl() }}" alt="{{ $equipment->name }}" loading="lazy" class="h-full w-full object-cover">
        @else
            <div class="flex h-full w-full items-center justify-center p-8 text-slate-600">
                <img src="{{ asset('images/placeholder.svg') }}" alt="placeholder" class="h-24 w-24 opacity-50">
            </div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="mb-2 flex items-start justify-between gap-2">
            <div>
                <h3 class="font-semibold text-slate-100">{{ $equipment->name }}</h3>
                <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $equipment->serial_number }}</p>
            </div>
            <x-badge-stock :stock="$equipment->available_stock" />
        </div>
        <p class="text-xs text-slate-400">{{ $equipment->category->name }}</p>
        <div class="mt-4 flex flex-1 items-end gap-2">
            @if($admin)
                <a href="{{ route('equipments.edit', $equipment) }}" class="rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800">Edit</a>
            @elseif(auth()->check() && auth()->user()->isStudent() && $equipment->available_stock > 0)
                <form method="POST" action="{{ route('carts.store') }}" class="w-full">
                    @csrf
                    <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-full rounded-lg bg-cyan-400 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Tambah Keranjang</button>
                </form>
            @endif
            <a href="{{ route('equipments.show', $equipment) }}" class="rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800">Detail</a>
        </div>
    </div>
</div>
