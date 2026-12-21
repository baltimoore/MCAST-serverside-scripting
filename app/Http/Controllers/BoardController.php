<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Board;
use App\Models\Column;
use App\Models\Card;

class BoardController extends Controller
{
    /**
     * READ METHODS
     */

    public function index()
    {
        $boards = Board::latest('updated_at')->get();
        return view('boards.index', compact('boards'));
    }

    public function kanban(int $boardId)
    {
        $board = Board::findOrFail($boardId);
        return view('boards.kanban', compact('board'));
    }

    public function edit(int $boardId)
    {
        $board = Board::findOrFail($boardId);
        return view('boards.edit', compact('board'));
    }



    /**
     * CREATE METHODS
     */

    public function store_board(Request $request) {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);
        $validated = $request->only(['title']);

        $newBoard = Board::create($validated);
        return redirect()->route('boards.kanban', $newBoard->id);
    }

    public function store_column(int $boardId, Request $request) {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'order' => ['required', 'integer', 'gte:0'],
        ]);
        $validated = $request->only(['title', 'order']);

        DB::transaction(function () use ($boardId, $validated) {
            // we have to reorder the cols now,
            // since we can place the new one between (current) 2nd and 3rd
            Column::where('board_id', $boardId)
                ->where('order', '>=', $validated['order'])
                ->increment('order');

            Column::create([
                'title' => $validated['title'],
                'order' => $validated['order'],
                'board_id' => $boardId,
            ]);
        });
    }

    public function store_task(int $boardId, Request $request) {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => [],
            'column' => ['required', 'integer', 'gte:0'],
            // order is automatically set, so we do not check it here
        ]);
        $validated = $request->only(['title', 'description', 'column']);

        // gotta check if column exists AND belongs to the board its made to
        $parentCol = Board::findOrFail($boardId)
            ->columns()->findOrFail($validated['column']);

        Card::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'column_id' => $parentCol->id,
        ]);
    }



    /**
     * UPDATE METHODS
     */

    public function update_board_and_col(int $boardId, Request $request) {

        dd($request);
        /**
         * $request = [ (the important parts, anyways)
         *      "board_title",
         *      "col" => [
         *          $col_id => [
         *              "title",
         *              "order",
         *              "cards" => [
         *                  $card_id => [ "order" ]
         *                  ..
         *              ]
         *          ]
         *          ..
         *      ]
         * ]
         */

        $board = Board::findOrFail($boardId);
        return view('boards.kanban', compact('board'));
    }
    public function update_task() { }

    public function delete() { }

    private function delete_board() { }
    private function delete_col() { }
    private function delete_task() { }
}
