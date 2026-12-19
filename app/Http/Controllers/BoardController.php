<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BoardController extends Controller
{
    /**
     * VIEW MANAGEMENT
     */

    function index()
    {
        return view('boards.index');
    }

    function create() { }

    function kanban()
    {
        return view('boards.kanban');
    }

    function edit()
    {
        return view('boards.edit');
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
