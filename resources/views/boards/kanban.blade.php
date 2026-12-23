<x-app>
    @pushOnce('styles')
        @vite('resources/css/pages/boards/kanban.scss')
    @endPushOnce
    @pushOnce('scripts')
        @vite('resources/js/pages/boards/kanban.js')
    @endPushOnce

    <section class="container board-control">
        <a class="back" href="{{ route('boards.index') }}">
            <span aria-hidden="true">←</span> Back to board list
        </a>
        <a class="btn btn-warn" href="{{ route('boards.edit', $board->id) }}">Edit board</a>
    </section>

    <h1 class="board-title">{{ $board->title }}</h1>
    <section class="container col-collection" data-board-id="{{ $board->id }}">

    @foreach ($board->columns as $col)
        <section class="col" data-col-id="{{ $col->id }}">
            <h2 class="col-title">{{ $col->title }}</h2>

            @foreach ($col->cards as $card)
                <x-task-card :task=$card
                    data-modal-open="#task-info-modal"
                />
            @endforeach
            <button type="button" class="btn btn-sqr"
                    data-modal-open="#task-create-modal"
                    data-new-task-col="{{ $col->id }}">+
            </button>
        </section>
    @endforeach
    @if (sizeof($board->columns) == 0)
        <p class="message">No columns exist. Create some though
            <a href="{{ route('boards.edit', $board->id) }}">edit</a>
        </p>
    @endif

    </section>

    <x-modal id="task-info-modal" title="Task info">
        <div class="content">
            <h3>This is the task's title</h3>
            <label style="font-weight:bold">Description:</label>
            <p></p>
        </div>
        <footer>
            <form id="task-delete-form" method="POST"
                action="{{ route('boards.destroy', $board->id) }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="objName" value="card" hidden>
                <input type="hidden" name="objId" hidden>

                <button type="button" class="btn btn-no delete">
                        Delete task
                </button>
            </form>
            <button type="button" class="btn btn-warn"
                    data-modal-open="#task-edit-modal">
                    Edit task details
            </button>
        </footer>
    </x-modal>

    <x-modal id="task-create-modal" title="Register a new task">
        <form action="{{ route('boards.store_task', $board->id) }}" method="post">
            @csrf
            <div class="content">
                <div class="notification no" hidden>This is an error message box</div>

                <label style="font-weight:bold">Title:</label>
                <input type="text" id="new-task-title" name="title" required>

                <label style="font-weight:bold">Description:</label>
                <textarea id="new-task-desc" name="description"></textarea>

                <label style="font-weight:bold">Column:</label>
                <select id="new-task-column" name="column">
                    <option selected disabled value="">Select a column this card belongs to</option>
                    @foreach ($board->columns as $col)
                        <option value="{{ $col->id }}">{{ $col->title }}</option>
                    @endforeach
                </select>
            </div>
            <footer>
                <button type="button" class="btn btn-warn" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-yes">Create</button>
            </footer>
        </form>
    </x-modal>

    <x-modal id="task-edit-modal" title="Edit task details">
        <form action="{{ route('boards.update_task', $board->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="content">
                <input type="hidden" hidden name="id">
                <div class="notification no" hidden>This is an error message box</div>

                <label style="font-weight:bold">Title:</label>
                <input type="text" name="title" required>

                <label style="font-weight:bold">Description:</label>
                <textarea id="new-task-desc" name="description"></textarea>

                <label style="font-weight:bold">Column:</label>
                <select name="column_id">
                    <option selected disabled value="">Select a column this card belongs to</option>
                    @foreach ($board->columns as $col)
                        <option value="{{ $col->id }}">{{ $col->title }}</option>
                    @endforeach
                </select>
            </div>
            <footer>
                <button type="button" class="btn btn-warn" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-yes">Update details</button>
            </footer>
        </form>
    </x-modal>

</x-app>
