@props([
    'task'
])

@php
throw_unless(
    $task instanceof \App\Models\Card,
    RuntimeException::class,
    'The $task parameter must be an instance of \App\Models\Card.'
);
@endphp

<button type="button" {{ $attributes->merge(['class' => 'card']) }}
    role="button" tabindex="0" aria-haspopup="dialog"
    data-task-id="{{ $task->id }}"
    data-task-title="{{ $task->title }}"
    data-task-desc="{{ $task->description ?? '' }}"
    data-task-col-id="{{ $task->column_id }}"
>
    <p class="title">{{ $task->title }}</p>
</button>
