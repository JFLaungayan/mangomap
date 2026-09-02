<div
    {{ $attributes->merge([
        'class' => 'app-loader'
    ]) }}
>
    <div class="page-loader-spinner"></div>

    @isset($text)

        <div class="page-loader-text">
            {{ $text }}
        </div>

    @endisset
</div>