@props([
    'title',
    'details',
])

<div {{ $attributes->merge(['class' => 'card']) }}>
    <p class="title">{{ $title }}</p>

    <div class="details">
        {{ $details }}
    </div>
</div>
