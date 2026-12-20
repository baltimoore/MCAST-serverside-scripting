<x-app>
    @push('styles')
        @vite('resources/css/pages/boards/kanban.scss')
    @endpush

    <section id="board-control" class="container">
        <a class="back" href="{{ route('boards.index') }}">
            <span aria-hidden="true">←</span> Back to board list
        </a>
        <a class="btn btn-warn" href="{{ route('boards.edit', 0) }}">Edit board</a>
    </section>

    <h1 class="board-title">{{ $board->title }}</h1>
    <section id="board" class="container">

    @foreach ($board->columns as $col)
        <section class="col">
            <h2 class="col-title">{{ $col->title }}</h2>

            @foreach ($col->cards as $card)
                <x-simple-card :title="$card->title">
                    <x-slot:details></x-slot:details>
                </x-simple-card>
            @endforeach
        </section>
    @endforeach

    </section>
</x-app>
