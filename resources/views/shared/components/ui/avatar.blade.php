@props([
    'size' => 40,
    'icon' => 'fa-user',
    'color' => 'primary',
    'image' => null
])

@if($image)
    <img src="{{ $image }}" 
         alt="Avatar" 
         class="rounded-circle" 
         style="width: {{ $size }}px; height: {{ $size }}px; object-fit: cover;">
@else
    <div class="bg-{{ $color }} text-white rounded-circle d-flex align-items-center justify-content-center" 
         style="width: {{ $size }}px; height: {{ $size }}px;">
        <i class="fas {{ $icon }}" style="font-size: {{ $size * 0.4 }}px;"></i>
    </div>
@endif
