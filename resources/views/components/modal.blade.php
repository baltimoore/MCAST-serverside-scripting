@pushOnce('styles')
    @vite('resources/css/components/_modal.scss')
@endPushOnce
@pushOnce('scripts')
    @vite('resources/js/components/modal.js')
@endPushOnce

@props([
    'id',
    'title' => null
])

<div class="modal-backdrop" hidden>
    <section
        class="container modal" id="{{ $id }}"
        role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title"
        tabindex="-1"
    >
        <header>
            <h2 id="{{ $id }}-title" class="modal-title">{{ $title }}</h2>
            <button type="button" class="modal-close" aria-label="Close"
                    data-modal-close>
                &times;
            </button>
        </header>

        {{ $slot }}
    </section>
</div>
