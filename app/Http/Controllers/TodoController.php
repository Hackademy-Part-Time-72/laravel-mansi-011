<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();
        return view('todo.index', ['todos' => $todos]);
    }

    public function create()
    {
        return view('todo.create');
    }

    public function store(Request $request)
    {
        //Accessor e Mutator
        Todo::create(
            [
                'title' => $request->title,
                'description' => $request->description,
            ]
        );

        return redirect()->route('todo.index')->with('success', 'Attività aggiunta con successo!');
    }

    public function edit(Todo $todo)
    {
        return view('todo.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'is_complete' => $request->is_complete,
        ]);


        return redirect()->route('todo.index')->with('success', 'Attività aggiornata con successo!');
    }


    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todo.index')->with('success', 'Attività eliminata con successo!');
    }
}
