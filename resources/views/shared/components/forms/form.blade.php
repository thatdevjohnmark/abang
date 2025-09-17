@props([
    'method' => 'POST',
    'action' => null,
    'ajax' => false,
    'loadingText' => 'Saving...',
    'files' => false
])

@php
    $attributes = $attributes->merge([
        'method' => $method === 'GET' ? 'GET' : 'POST',
        'action' => $action,
        'enctype' => $files ? 'multipart/form-data' : null,
        'data-ajax-form' => $ajax ? 'true' : null,
        'data-loading-text' => $loadingText
    ]);
@endphp

<form {{ $attributes }}>
    @if($method !== 'GET')
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif
    @endif
    
    {{ $slot }}
</form>