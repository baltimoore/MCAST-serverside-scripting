<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;

class BoardController extends Controller
{
    /**
     * VIEW MANAGEMENT
     */

    public function index()
    {
        $boards = Board::latest('updated_at')->get();
        return view('boards.index', compact('boards'));
    }

    /*
     * Method receives a POST request from a form, to create a new Board instance
     * On success, redirects user to the newly-created board
    **/
    public function store_board(Request $request) {
        $request->validate([
            'title' => 'required'
        ]);
        $newBoard = Board::create($request->all());
        return redirect()->route('boards.kanban', $newBoard->id);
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
     * FORM VALIDATION
     */
    public function update() { }

    private function update_board_and_col() { }
    private function update_task() { }

    public function delete() { }

    private function delete_board() { }
    private function delete_col() { }
    private function delete_task() { }
}
