@props([
    'label' => null,
    'help' => null,
    'required' => false,
    'size' => 'md',
    'error' => null,
    'options' => [],
    'placeholder' => 'Select an option',
    'value' => null
])

@php
    $selectClasses = 'form-select';
    if ($size === 'sm') $selectClasses .= ' form-select-sm';
    if ($size === 'lg') $selectClasses .= ' form-select-lg';
    if ($error) $selectClasses .= ' is-invalid';
    
    $selectId = $attributes->get('id', $attributes->get('name'));
    $selectedValue = $value ?? old($attributes->get('name'));
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $selectId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    <select {{ $attributes->merge(['class' => $selectClasses]) }}>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        
        @foreach($options as $key => $option)
            @if(is_array($option))
                <option value="{{ $key }}" {{ $selectedValue == $key ? 'selected' : '' }}>
                    {{ $option['label'] }}
                </option>
            @else
                <option value="{{ $key }}" {{ $selectedValue == $key ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endif
        @endforeach
    </select>
    
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>