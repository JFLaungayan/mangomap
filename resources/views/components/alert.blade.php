@props(['type' => 'info', 'message' => null])

@php
    $classes = match($type){
        'success' => 'alert-success',
        'error' => 'alert-error',
        default => 'alert-info'
    };
@endphp
<div class="alert {{ $classes }}">
    {{ $message ?? $slot }}
    
    <button type="button" class="alert-close">
        <span class="material-symbols-outlined">close</span>
    </button>
</div>