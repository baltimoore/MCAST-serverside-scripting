<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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

    public function store_board(Request $request) : JsonResponse|RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);
        $validated = $request->only(['title']);

        $newBoard = Board::create($validated);

        $message = "Board successfully created!";
        if ($request->ajax()) {
            return response()->json([
                'message' => $message,
                'redirect' => route('boards.kanban', $newBoard->id)
            ]);
        }
        return redirect()->route('boards.kanban', $newBoard->id)
            ->with('success', $message);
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

        // dd($request);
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

        $validated = $request->validate([
            'board_title' => ['required', 'string', 'max:255'],

            'col' => ['sometimes', 'array'],
            'col.*' => ['required', 'array:title,order,cards'],
            'col.*.title' => ['required', 'string', 'max:255'],
            'col.*.order' => ['required', 'integer', 'min:0'],

            'col.*.cards' => ['sometimes', 'array'],
            'col.*.cards.*' => ['required', 'array:order'],
            'col.*.cards.*.order' => ['required', 'integer', 'min:0'],
        ]);

        $board = Board::findOrFail($boardId);

        // this is SO not performant but I WANT SLEEP
        DB::transaction(function () use ($board, $validated) {
            $board->title = $validated['board_title'];
            $board->save();

            if (! array_key_exists('col', $validated)) return;
            foreach ($validated['col'] as $colId => $colData) {
                // gotta check if column exists
                $col = $board->columns()->findOrFail($colId);
                $col->title = $colData['title'];
                $col->order = $colData['order'];
                // i will PRAY TO GOD orders do not overlap
                $col->save();

                if (! array_key_exists('cards', $colData)) continue;
                foreach ($colData['cards'] as $cardId => $cardData) {
                    $card = $col->cards()->findOrFail($cardId);
                    // we ONLY set card order here. nothing else.
                    $card->order = $cardData['order'];
                    $card->save();
                }
            }
        });

        // send them to the new board they modified
        return redirect()->route('boards.kanban', $board->id);
    }

    public function update_task(int $boardId, Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'gte:0'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'column_id' => ['required', 'integer', 'gte:0'],
        ]);

        DB::transaction(function () use ($boardId, $validated) {
            //double-check if card/task belongs to board
            $card = Card::whereKey($validated['id'])
                ->whereHas('column', function ($query) use ($boardId) {
                    $query->where('board_id', $boardId);
                })->firstOrFail();

            $parentBoard = Board::findOrFail($boardId);
            $oldCol = $parentBoard->columns()
                                  ->findOrFail($card->column_id);
            $newCol = $parentBoard->columns()
                                  ->findOrFail($validated['column_id']);

            // update values
            $card->title = $validated['title'];
            $card->description = $validated['description'] ?? '';

            if ($oldCol->id == $newCol->id) {
                $card->save();
                return;
            }
            // assuming col was changed, we need to update the orders as well

            // Close the gap in the old column.
            $oldColCards = $oldCol->cards()->whereKeyNot($card->id)
                ->orderBy('order')->orderBy('id')
                ->get()->all();
            self::reindexCards($oldColCards);
            // place edited card as last in the new col
            // (i'm assuming new col is correctly indexed)
            $card->column_id = $newCol->id;
            $card->order = $newCol->cards()->count();

            $card->save();
        });
        return redirect()->route('boards.kanban', $boardId);
    }

    public function update_task_order(int $boardId, Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'gte:0'],
            'order' => ['required', 'integer', 'gte:0'],
            'column_id' => ['required', 'integer', 'gte:0'],
        ]);

        DB::transaction(function () use ($boardId, $validated) {
            //double-check if card/task belongs to board
            $card = Card::whereKey($validated['id'])
                ->whereHas('column', function ($query) use ($boardId) {
                    $query->where('board_id', $boardId);
                })->firstOrFail();

            // check if we actually NEED to do anything
            if ($card->order == $validated['order']
             && $card->column_id == $validated['column_id'])
                return;

            $parentBoard = Board::findOrFail($boardId);
            $oldCol = $parentBoard->columns()
                                  ->findOrFail($card->column_id);
            $newCol = $parentBoard->columns()
                                  ->findOrFail($validated['column_id']);

            // check if we changed column
            if ($oldCol->is($newCol)) {
                $oldColCards = $oldCol->cards()->whereKeyNot($card->id)
                    ->orderBy('order')->orderBy('id')
                    ->get()->all();

                // clamp the order to the col's card count & insert
                $insertAt = min($validated['order'], count($oldColCards));
                array_splice($oldColCards, $insertAt, 0, [$card]);

                self::reindexCards($oldColCards);
            }
            // guess we did
            else {
                $oldColCards = $oldCol->cards()->whereKeyNot($card->id)
                    ->orderBy('order')->orderBy('id')
                    ->get()->all();
                $newColCards = $newCol->cards()->whereKeyNot($card->id)
                    ->orderBy('order')->orderBy('id')
                    ->get()->all();

                // clamp the order to the col's card count & insert
                $insertAt = min($validated['order'], count($newColCards));
                array_splice($newColCards, $insertAt, 0, [$card]);
                $card->column_id = $newCol->id;

                self::reindexCards($newColCards);
                self::reindexCards($oldColCards);
            }
        });
    }

    private static function reindexCards(array $cards): void {
        foreach ($cards as $index => $card) {
            $card->order = $index;
            $card->save();
        }
    }



    /**
     * DELETE METHODS
     */
    public function destroy(int $boardId, Request $request) {
        $managedObj = ['board', 'column', 'card'];
        $validated = $request->validate([
            'objName' => ['required', 'string', Rule::in($managedObj)],
            'objId' => ['required', 'integer', 'gte:0'],
        ]);

        match ($validated['objName']) {
            'board' =>
                self::destroy_board($boardId, $validated['objId']),
            'column' =>
                self::destroy_col($boardId, $validated['objId']),
            'card' =>
                self::destroy_task($boardId, $validated['objId']),
        };

        // deletion was successful, manage the redirect
        if ($validated['objName'] === 'board') {
            return redirect()->route('boards.index');
        }
        if ($validated['objName'] === 'card') {
            return redirect()->route('boards.kanban', $boardId);
        }

        return redirect()->route('boards.edit', $boardId);
    }

    private static function destroy_board(int $boardId, int $objId) {
        if ($boardId != $objId)
            abort(404);
        $board = Board::findOrFail($boardId);
        $board->delete();
    }
    private static function destroy_col(int $boardId, int $colId) {
        $col = Board::findOrFail($boardId)
         ->columns()->findOrFail($colId);
        $col->delete();
    }
    private static function destroy_task(int $boardId, int $cardId) {
        $card = Card::whereKey($cardId)
            ->whereHas('column', function ($query) use ($boardId) {
                $query->where('board_id', $boardId);
            })->firstOrFail();
        $card->delete();
    }
}
