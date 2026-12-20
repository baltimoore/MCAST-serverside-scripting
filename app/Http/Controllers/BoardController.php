<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;

class BoardController extends Controller
{
    /**
     * VIEW MANAGEMENT
     */

    function index()
    {
        $boards = Board::latest('updated_at')->get();
        return view('boards.index', compact('boards'));
    }

    function create() { }

    function kanban(int $boardId)
    {
        $board = Board::findOrFail($boardId);
        return view('boards.kanban', compact('board'));
    }

    function edit(int $boardId)
    {
        $board = Board::findOrFail($boardId);
        return view('boards.edit', compact('board'));
    }

    /**
     * FORM VALIDATION
     */
    function update() { }

    function update_board_and_col() { }
    function update_task() { }

    function delete() { }

    function delete_board() { }
    function delete_col() { }
    function delete_task() { }
}
