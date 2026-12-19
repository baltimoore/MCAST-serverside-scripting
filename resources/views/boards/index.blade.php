<x-app>
    @push('styles')
        @vite('resources/css/pages/boards/index.scss')
    @endpush

    <section id="board-collection" class="container">
    @foreach ([
        "Funeh board title",
        "another epic board",
        "programming homework i need to do",
        "drawing tasks"
    ] as $boardTitle)
        <a href="{{ route('boards.kanban', 0) }}">
            <x-simple-card :title=$boardTitle>
                <x-slot:details>
                    Last modified:
                    <time datetime="">X hours ago</time>
                </x-slot:details>
            </x-simple-card>
        </a>
    @endforeach
    </section>
</x-app>
