@php
$stock = $stock ?? 0;
if ($stock === 0) {
    $class = 'bg-rose-400/10 text-rose-400 border-rose-400/30';
    $text = 'Habis';
} elseif ($stock <= 5) {
    $class = 'bg-amber-400/10 text-amber-400 border-amber-400/30';
    $text = "Menipis: {$stock}";
} else {
    $class = 'bg-emerald-400/10 text-emerald-400 border-emerald-400/30';
    $text = "Stok: {$stock}";
}
@endphp
<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $class }}">
    {{ $text }}
</span>
