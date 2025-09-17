@props([
    'label' => null,
    'value' => null
])

<div>
    @if($label)
        <label class="form-label fw-semibold">{{ $label }}</label>
    @endif
    <div class="p-2 bg-light rounded">
        {{ $slot->isEmpty() ? ($value ?? 'N/A') : $slot }}
    </div>
</div>
