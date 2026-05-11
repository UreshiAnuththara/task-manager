<div class="p-6 bg-white shadow rounded-lg border border-gray-200 relative">
    <h3 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Tasks for {{ $project->name }}</h3> 

    <form wire:submit.prevent="addTask" class="mb-6 flex gap-2">
        <input type="text" wire:model="title" placeholder="Add a task..." 
               class="border rounded p-2 flex-grow focus:ring-2 focus:ring-blue-500 shadow-sm">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-bold">
            Add
        </button>
    </form>

    <ul class="space-y-3">
        @foreach($project->tasks as $task)
            <li class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 transition shadow-sm">
                <div class="flex items-center gap-3 flex-grow">
                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" 
                           {{ $task->is_completed ? 'checked' : '' }}
                           class="w-5 h-5 cursor-pointer rounded text-blue-600"> 
                    
                    @if($editingTaskId === $task->id)
                        <div class="flex items-center gap-2 flex-grow">
                            <input type="text" wire:model="editingTitle" class="border rounded p-1 flex-grow text-sm focus:ring-1 focus:ring-blue-400">
                            <button wire:click="updateTask" class="bg-green-500 text-white px-2 py-1 text-xs rounded font-bold">Save</button>
                            <button wire:click="$set('editingTaskId', null)" class="text-gray-400 text-xs">Cancel</button>
                        </div>
                    @else
                        <span class="{{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }} font-medium">
                            {{ $task->title }} 
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if($editingTaskId !== $task->id)
                        <button wire:click="startEdit({{ $task->id }}, '{{ addslashes($task->title) }}')" class="text-indigo-500 hover:text-indigo-700 text-sm font-bold">Edit</button>
                    @endif
                    
                    <button wire:click="triggerConfirm({{ $task->id }})" class="text-red-400 hover:text-red-600 font-bold text-sm">
                        Delete
                    </button>
                </div>
            </li>
        @endforeach
    </ul>

    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-x-hidden overflow-y-auto outline-none focus:outline-none">
            <div class="relative w-auto max-w-sm mx-auto my-6">
                <div class="fixed inset-0 bg-black opacity-50"></div>
                
                <div class="relative flex flex-col w-full bg-white border-0 rounded-lg shadow-lg outline-none focus:outline-none p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Are you sure?</h3>
                    <p class="text-gray-600 mb-6 text-sm">Do you really want to delete this task? This process cannot be undone.</p>
                    
                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="$set('isModalOpen', false)" class="px-4 py-2 text-gray-500 bg-gray-100 rounded hover:bg-gray-200 transition text-sm font-bold">
                            Cancel
                        </button>
                        <button wire:click="deleteTask({{ $confirmingTaskId }})" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition text-sm font-bold shadow-md">
                            Yes, Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>