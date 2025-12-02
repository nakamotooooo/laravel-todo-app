<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Todo;

class TodoManager extends Component
{
    public $title = '';

    // Validation rules
    protected $rules = [
        'title' => 'required|min:3',
    ];

    // Create a new Todo
    public function createTodo()
    {
        $this->validate();

        Todo::create([
            'title' => $this->title,
            'is_completed' => false,
        ]);

        $this->reset('title'); // Clear input
    }

    // Toggle Completed Status
    public function toggleTodo($id)
    {
        $todo = Todo::find($id);
        if ($todo) {
            $todo->update([
                'is_completed' => !$todo->is_completed
            ]);
        }
    }

    // Delete Todo
    public function deleteTodo($id)
    {
        Todo::find($id)->delete();
    }

    // Render the view with latest todos
    public function render()
    {
        return view('livewire.todo-manager', [
            'todos' => Todo::latest()->get()
        ]);
    }
}