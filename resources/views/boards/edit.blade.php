<x-app>
    @push('styles')
        @vite('resources/css/pages/boards/kanban.scss')
        @vite('resources/css/pages/boards/edit.scss')
    @endpush

    <section id="board-control" class="container">
        <a class="back" href="{{ route('boards.kanban', 0) }}">
            <span aria-hidden="true">←</span> Discard changes and return
        </a>
        <div class="btns">
            <button type="submit" class="btn btn-no">Delete board</button>
            <button type="submit" class="btn btn-yes">Save changes</button>
        </div>
    </section>

    <input type="text" class="board-title" value="Kanban board">
    <section id="board" class="container">

    @foreach (['To do', 'Development', 'Testing', 'Done'] as $col)
        <section class="col">
            <input class="col-title" type="text" value="{{ $col }}">
            <button type="button" class="btn btn-no delete">
                <i class="ph ph-trash"></i>
            </button>

            @foreach (['task 1', 'task 2', 'task3'] as $card)
                <x-simple-card :title="$card">
                    <x-slot:details></x-slot:details>
                </x-simple-card>
            @endforeach

            <div class="col-ctrl">
                <button type="button" class="btn"><i class="ph ph-caret-left"></i></button>
                <button type="button" class="btn"><i class="ph ph-plus"></i></button>
                <button type="button" class="btn"><i class="ph ph-caret-right"></i></button>
            </div>
        </section>
    @endforeach

    </section>
</x-app>
