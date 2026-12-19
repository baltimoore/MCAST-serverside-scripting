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

    <h1 class="board-title">Kanban board</h1>
    <section id="board" class="container">

    @foreach (['To do', 'Development', 'Testing', 'Done'] as $col)
        <section class="col">
            <h2 class="col-title">{{ $col }}</h2>

            @foreach (['task 1', 'task 2', 'task3'] as $card)
                <x-simple-card :title="$card">
                    <x-slot:details></x-slot:details>
                </x-simple-card>
            @endforeach
        </section>
    @endforeach

    </section>
</x-app>
