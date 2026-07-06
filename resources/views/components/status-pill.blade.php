@php
$status = $status ?? 'pending';
$map = [
    'pending' => ['bg-amber-400/10 text-amber-400 border-amber-400/30', 'Pending'],
    'approved' => ['bg-emerald-400/10 text-emerald-400 border-emerald-400/30', 'Disetujui'],
    'rejected' => ['bg-rose-400/10 text-rose-400 border-rose-400/30', 'Ditolak'],
    'returned' => ['bg-slate-500/10 text-slate-400 border-slate-500/30', 'Dikembalikan'],
];
[$class, $label] = $map[$status] ?? $map['pending'];
@endphp
<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $class }}">
    {{ $label }}
</span>
