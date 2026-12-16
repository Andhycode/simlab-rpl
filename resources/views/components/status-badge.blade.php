@props(['status'])

@php
    [$badge, $dot] = match ($status) {
        'Tersedia', 'Dikembalikan' => ['bg-emerald-100 text-emerald-800 ring-emerald-200', 'bg-emerald-500'],
        'Dipinjam', 'Ditolak' => ['bg-rose-100 text-rose-800 ring-rose-200', 'bg-rose-500'],
        'Maintenance', 'Pending' => ['bg-amber-100 text-amber-800 ring-amber-200', 'bg-amber-500'],
        'Disetujui' => ['bg-sky-100 text-sky-800 ring-sky-200', 'bg-sky-500'],
        default => ['bg-gray-100 text-gray-700 ring-gray-200', 'bg-gray-400'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {$badge}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $status }}
</span>
