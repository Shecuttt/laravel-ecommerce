@props(['status'])

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ match ($status->getColor()) {
    'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
    'info' => 'bg-blue-50 text-blue-800 border-blue-200',
    'primary' => 'bg-purple-50 text-purple-800 border-purple-200',
    'success' => 'bg-green-50 text-green-800 border-green-200',
    'danger' => 'bg-red-50 text-red-800 border-red-200',
} }}">{{ $status->getLabel() }}</span>
