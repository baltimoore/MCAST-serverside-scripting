<x-app>
    @pushOnce('styles')
        @vite('resources/css/pages/boards/index.scss')
    @endPushOnce
    @pushOnce('scripts')
        @vite('resources/js/pages/boards/index.js')
    @endPushOnce

    <section class="container board-control">
        <a class="back" href="{{ route('index') }}">
            <span aria-hidden="true">←</span> Return home
        </a>

        <button type="submit" class="btn btn-yes"
                data-modal-open="#board-create-modal">+ Add board</button>
    </section>

    <section id="board-collection" class="container">
        <input type="text" name="search" id="searchbar"
        placeholder="What boards would you like to filter...">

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
    @if (sizeof($boards) == 0)
        <p class="message">No boards exist. Create some though
            <a href="#" data-modal-open="#board-create-modal">this form</a>
        </p>
    @endif
    </section>

    <x-modal id="board-create-modal" title="Register a new board">
        <form action="{{ route('boards.store_board') }}" method="post">
            @csrf
            <div class="content">
                <div class="notification no" hidden>This is an error message box</div>

                <label style="font-weight:bold">Title:</label>
                <input type="text" id="new-board-title" name="title" required>
            </div>
            <footer>
                <button type="button" class="btn btn-warn" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-yes">Create</button>
            </footer>
        </form>
    </x-modal>
</x-app>
