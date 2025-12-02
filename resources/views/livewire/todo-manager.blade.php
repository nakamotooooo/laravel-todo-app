<div class="min-h-screen bg-gray-100 flex items-center justify-center py-10 px-4">
    <div class="bg-white w-full max-w-md rounded-lg shadow-lg overflow-hidden">
        
        <!-- Header -->
        <div class="bg-indigo-600 px-6 py-4">
            <h1 class="text-white text-2xl font-bold">My Todo List</h1>
            <p class="text-indigo-200 text-sm">Manage your tasks efficiently</p>
        </div>

        <!-- Input Area -->
        <div class="p-6 border-b border-gray-200">
            <form wire:submit.prevent="createTodo" class="flex gap-2">
                <input 
                    type="text" 
                    wire:model="title" 
                    placeholder="What needs to be done?" 
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                <button 
                    type="submit" 
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition"
                >
                    Add
                </button>
            </form>
            @error('title') 
                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
            @enderror
        </div>

        <!-- Todo List -->
        <ul class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
            @forelse($todos as $todo)
                <li class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <!-- Toggle Checkbox -->
                        <button 
                            wire:click="toggleTodo({{ $todo->id }})"
                            class="w-6 h-6 rounded border flex items-center justify-center transition
                            {{ $todo->is_completed ? 'bg-green-500 border-green-500' : 'border-gray-300 hover:border-indigo-500' }}"
                        >
                            @if($todo->is_completed)
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </button>
                        
                        <!-- Title -->
                        <span class="{{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                            {{ $todo->title }}
                        </span>
                    </div>

                    <!-- Delete Button -->
                    <button 
                        wire:click="deleteTodo({{ $todo->id }})" 
                        wire:confirm="Are you sure you want to delete this task?"
                        class="text-gray-400 hover:text-red-500 transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </li>
            @empty
                <li class="px-6 py-8 text-center text-gray-500">
                    No tasks yet. Add one above!
                </li>
            @endforelse
        </ul>
    </div>
</div>