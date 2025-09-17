@props([
    'label' => null,
    'help' => null,
    'required' => false,
    'size' => 'md',
    'error' => null,
    'accept' => null,
    'multiple' => false,
    'preview' => false
])

@php
    $inputClasses = 'form-control';
    if ($size === 'sm') $inputClasses .= ' form-control-sm';
    if ($size === 'lg') $inputClasses .= ' form-control-lg';
    if ($error) $inputClasses .= ' is-invalid';
    
    $inputId = $attributes->get('id', $attributes->get('name'));
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $inputId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    <input {{ $attributes->merge([
        'class' => $inputClasses,
        'type' => 'file',
        'accept' => $accept,
        'multiple' => $multiple
    ]) }}>
    
    @if($preview && $attributes->get('name'))
        <div class="mt-2" id="preview-{{ $inputId }}"></div>
    @endif
    
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>