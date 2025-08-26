<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-purple-900 to-purple-700 p-8 flex flex-col items-center">

        <h1 class="text-4xl font-extrabold text-white mb-8 text-center">📋 My To-Do List</h1>

        <form action="{{ route('tasks.store') }}" method="POST" class="w-full max-w-lg bg-white p-6 rounded shadow-lg mb-8">
            @csrf
            <div class="mb-4">
                <input type="text" name="title" placeholder="Task Title" 
                       class="w-full p-3 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500" required>
            </div>
            <div class="mb-4">
                <textarea name="description" placeholder="Task Description (optional)" rows="3"
                          class="w-full p-3 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
            </div>
            <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 text-lg rounded-lg shadow-md transition">
                ➕ Add Task
            </button>
        </form>

        <div class="w-full max-w-lg space-y-4">
            @forelse($tasks as $task)
                <div class="bg-gray-50 p-4 rounded-lg shadow-lg border border-gray-200">
                    
            
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                        <div class="w-full">
                            <h2 class="text-lg font-semibold {{ $task->is_done ? 'line-through text-gray-400' : 'text-purple-900' }}">
                                {{ $task->title }}
                            </h2>
                            @if($task->description)
                                <p class="text-gray-700 {{ $task->is_done ? 'line-through text-gray-400' : '' }}">{{ $task->description }}</p>
                            @endif
                            @if($task->is_done)
                                <p class="text-green-600 font-medium mt-1">✅ Task is completed</p>
                            @endif
                        </div>

            
                        <div class="flex gap-2 mt-2 md:mt-0">
                            @if(!$task->is_done)
                                <form action="{{ route('tasks.done', $task) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow-sm transition">✔ Done</button>
                                </form>
                            @endif

                    
                            <button onclick="toggleEdit(this)" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm transition edit-btn">✏ Edit</button>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-sm transition">🗑 Delete</button>
                            </form>
                        </div>
                    </div>

                    
                    <form action="{{ route('tasks.update', $task) }}" method="POST" class="edit-form hidden mt-4 space-y-3">
                        @csrf @method('PATCH')
                        <input type="text" name="title" value="{{ $task->title }}" 
                               class="w-full p-2 border rounded">
                        <input type="text" name="description" value="{{ $task->description }}" 
                               class="w-full p-2 border rounded">
                        <div class="flex gap-2">
                            <button type="submit" class="w-1/2 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">💾 Save</button>
                            <button type="button" onclick="toggleEdit(this)" class="w-1/2 bg-gray-500 hover:bg-gray-600 text-white py-2 rounded-lg">❌ Cancel</button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="text-white text-center">No tasks yet. Add a task above!</p>
            @endforelse
        </div>
    </div>

    
    <script>
        function toggleEdit(button) {
            const card = button.closest('div.bg-gray-50'); 
            const editForm = card.querySelector('.edit-form');
            const displayArea = card.querySelector('.flex.md\\:flex-row'); 
            if (editForm.classList.contains('hidden')) {
                editForm.classList.remove('hidden');
                displayArea.classList.add('hidden');
            } else {
                editForm.classList.add('hidden');
                displayArea.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>
