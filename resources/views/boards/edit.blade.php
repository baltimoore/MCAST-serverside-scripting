<x-app>
    @pushOnce('styles')
        @vite('resources/css/pages/boards/kanban.scss')
        @vite('resources/css/pages/boards/edit.scss')
    @endPushOnce
    @pushOnce('scripts')
        @vite('resources/js/pages/boards/edit.js')
    @endPushOnce
<form id="board" class="container"
      action="{{ route('boards.update_board_and_col', $board->id) }}" method="POST"
>
    @method('PUT')
    @csrf
    <section class="container board-control">
        <a class="back" href="{{ route('boards.kanban', $board->id) }}">
            <span aria-hidden="true">←</span> Discard changes and return
        </a>
        <div class="btns">
            <button type="button" class="btn btn-no delete"
                    data-delete-name="board" data-delete-id="{{ $board->id }}">
                Delete board
            </button>
            <button type="submit" class="btn btn-yes">Save changes</button>
        </div>
    </section>

    <input type="text" class="board-title" name="board_title" value="{{ $board->title }}">

    <section class="container col-collection">
        <section class="col col-0">
            <div class="col-ctrl">
                <button type="button" class="btn btn-sqr" data-col-switch>
                    <i class="ph ph-caret-left"></i>
                </button>
                <button type="button" class="btn btn-sqr"
                        data-modal-open="#col-create-modal"
                        data-col-order="0">
                    <i class="ph ph-plus"></i>
                </button>
                <button type="button" class="btn btn-sqr" data-col-switch>
                    <i class="ph ph-caret-right"></i>
                </button>
            </div>
        </section>

    @foreach ($board->columns as $col)
        <section class="col">
            <input class="col-title" type="text"
                   name="col[{{ $col->id }}][title]" value="{{ $col->title }}">
            <button type="button" class="btn btn-sqr btn-no delete"
                data-delete-name="column" data-delete-id="{{ $col->id }}"
            >
                <i class="ph ph-trash"></i>
            </button>

            <input type="hidden" hidden
                   name="col[{{ $col->id }}][order]" value="{{ $col->order }}">

            @foreach ($col->cards as $card)
                <x-simple-card :title="$card->title">
                    <x-slot:details>
                    <input type="hidden" hidden
                           name="col[{{ $col->id }}][cards][{{ $card->id }}][order]"
                           value="{{ $card->order }}">
                    </x-slot:details>
                </x-simple-card>
            @endforeach

            <div class="col-ctrl">
                <button type="button" class="btn btn-sqr" data-col-switch>
                    <i class="ph ph-caret-left"></i>
                </button>
                <button type="button" class="btn btn-sqr"
                        data-modal-open="#col-create-modal"
                        data-col-order="{{ $loop->iteration }}">
                    <i class="ph ph-plus"></i>
                </button>
                <button type="button" class="btn btn-sqr" data-col-switch>
                    <i class="ph ph-caret-right"></i>
                </button>
            </div>
        </section>
    @endforeach
    </section>
</form>

<x-modal id="col-create-modal" title="Register a new column">
    <form action="{{ route('boards.store_column', $board->id) }}" method="post">
        @csrf
        <div class="content">
            <div class="notification no" hidden>This is an error message box</div>
            <input type="hidden" hidden name="order">

            <label style="font-weight:bold">Title:</label>
            <input type="text" id="new-board-title" name="title" required>
        </div>
        <footer>
            <button type="button" class="btn btn-warn" data-modal-close>Cancel</button>
            <button type="submit" class="btn btn-yes">Create</button>
        </footer>
    </form>
</x-modal>

<form id="form-delete" method="POST" hidden
      action="{{ route('boards.destroy', $board->id) }}">
    @csrf
    @method('DELETE')
    <input type="hidden" name="objName" hidden>
    <input type="hidden" name="objId" hidden>
</form>

</x-app>
