<x-app>
    @push('styles')
        @vite('resources/css/pages/boards/index.scss')
    @endpush

    <section id="board-control" class="container">
        <a class="back" href="{{ route('index') }}">
            <span aria-hidden="true">←</span> Return home
        </a>

        <button type="submit" class="btn btn-yes">+ Add board</button>
        <input type="text" name="search" id="searchbar">
    </section>


    <section id="board-collection" class="container">
    @foreach ($boards as $board)
        <a href="{{ route('boards.kanban', $board->id) }}">
            <x-simple-card :title="$board->title">
                <x-slot:details>
                    Last modified:
                    <time datetime="{{ $board->updated_at->toIso8601String() }}">
                        {{ $board->updated_at->diffForHumans() }}
                    </time>
                </x-slot:details>
            </x-simple-card>
        </a>
    @endforeach
    </section>
</x-app>
