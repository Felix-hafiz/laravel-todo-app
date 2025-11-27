<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    //
    public function create(Request $request)
    {
        $request->validate([
            'todo' => 'required',
        ]);

        $todo = new Todo;
        $todo->message = $request->input('todo');
        $todo->save();

        return redirect('/todo')->with('success', 'Todo added successfully!');
    }

    public function get()
    {
        $todos = Todo::all();
        return view('todo', ['todos' => $todos]);
    }

    public function delete(string $id)
    {
        $todo = Todo::find($id);
        $todo->delete();

        return redirect('/todo')->with('success', 'Todo deleted successfully!');
    }

    public function update(string $id)
    {
        $todo = Todo::find($id);
        $todo->completed = !$todo->completed;
        $todo->save();

        return redirect('/todo')->with('success', 'Todo updated successfully!');
    }
}
