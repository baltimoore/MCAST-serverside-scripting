<x-app>
    @push('styles')
        @vite('resources/css/pages/boards/kanban.scss')
    @endpush
    @push('scripts')
        @vite('resources/js/pages/boards/kanban.js')
    @endpush

    <section id="board-control" class="container">
        <a class="back" href="{{ route('boards.index') }}">
            <span aria-hidden="true">←</span> Back to board list
        </a>
        <a class="btn btn-warn" href="{{ route('boards.edit', $board->id) }}">Edit board</a>
    </section>

    <h1 class="board-title">{{ $board->title }}</h1>
    <section id="board" class="container">

    @foreach ($board->columns as $col)
        <section class="col">
            <h2 class="col-title">{{ $col->title }}</h2>

            @foreach ($col->cards as $card)
                <x-task-card :task=$card
                    data-modal-open="#task-modal"
                />
            @endforeach
            <button type="button" class="btn btn-sqr">+</button>
        </section>
    @endforeach

    </section>

    <x-modal id="task-modal" title="Testing modal">
        <div class="content">
            <label style="font-weight:bold">Description:</label>
            <p></p>
        </div>
        <footer>
            <button type="button" class="btn btn-warn">Edit task details</button>
        </footer>
    </x-modal>
</x-app>
