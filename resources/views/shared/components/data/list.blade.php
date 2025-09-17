@props([
    'label' => null,
    'help' => null,
    'required' => false,
    'size' => 'md',
    'error' => null,
    'rows' => 3,
    'value' => null
])

@php
    $textareaClasses = 'form-control';
    if ($size === 'sm') $textareaClasses .= ' form-control-sm';
    if ($size === 'lg') $textareaClasses .= ' form-control-lg';
    if ($error) $textareaClasses .= ' is-invalid';
    
    $textareaId = $attributes->get('id', $attributes->get('name'));
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $textareaId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    <textarea {{ $attributes->merge([
        'class' => $textareaClasses,
        'rows' => $rows
    ]) }}>{{ $value ?? old($attributes->get('name')) }}</textarea>
    
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>