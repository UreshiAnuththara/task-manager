<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager - Assignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
        /* පිරිසිදු Font එකක් පාවිච්චි කරමු */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 p-6 md:p-12 text-gray-900" x-data="{ openDeleteModal: false, postUrl: '' }">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Project Management</h1>
                <p class="text-slate-500 mt-1">Organize and track your engineering projects</p>
            </div>
            <a href="{{ route('projects.create') }}" class="mt-4 md:mt-0 inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Add New Project
            </a>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-xl shadow-sm flex items-center">
                <svg class="h-5 w-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-xl shadow-sm flex items-center">
                <svg class="h-5 w-5 text-emerald-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-xl shadow-slate-200/50 rounded-3xl overflow-hidden border border-slate-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 font-bold text-slate-600 uppercase text-xs tracking-wider">Project Name</th>
                        <th class="px-8 py-5 font-bold text-slate-600 uppercase text-xs tracking-wider">Progress</th>
                        <th class="px-8 py-5 font-bold text-slate-600 uppercase text-xs tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($projects as $project)
                        <tr class="group hover:bg-slate-50/80 transition-colors duration-150">
                            <td class="px-8 py-6">
                                <a href="{{ route('projects.show', $project) }}" class="text-lg font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                    {{ $project->name }}
                                </a>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center">
                                    <div class="flex-grow bg-slate-100 rounded-full h-2.5 mr-4 max-w-[150px]">
                                        @php
                                            $total = $project->tasks->count();
                                            $completed = $project->tasks->where('is_completed', true)->count();
                                            $percentage = $total > 0 ? ($completed / $total) * 100 : 0;
                                        @endphp
                                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-xs px-3 py-1.5 rounded-lg font-bold border border-emerald-100">
                                        {{ $completed }} / {{ $total }} Tasks
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-6">
                                    <a href="{{ route('projects.edit', $project) }}" class="text-slate-400 hover:text-indigo-600 font-bold transition-colors">
                                        Edit
                                    </a>
                                    
                                    <button type="button" 
                                            @click="openDeleteModal = true; postUrl = '{{ route('projects.destroy', $project) }}'" 
                                            class="inline-flex items-center text-slate-400 hover:text-red-500 font-bold transition-colors">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($projects->isEmpty())
                <div class="p-20 text-center">
                    <p class="text-slate-400 font-medium">No projects found. Start by creating one!</p>
                </div>
            @endif
        </div>
    </div>

    <div x-show="openDeleteModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-cloak>
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-8 border border-slate-100" @click.away="openDeleteModal = false">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-2xl bg-red-50 mb-6">
                    <svg class="h-8 w-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-3">Delete Project?</h3>
                <p class="text-slate-500 leading-relaxed mb-8 text-sm">
                    This action is permanent. Projects with <span class="text-red-500 font-bold">incomplete tasks</span> cannot be deleted.
                </p>
            </div>
            <div class="flex flex-col gap-3">
                <form :action="postUrl" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 font-bold shadow-lg shadow-red-200 transition-all active:scale-95">
                        Yes, Confirm Delete
                    </button>
                </form>
                <button @click="openDeleteModal = false" class="w-full px-6 py-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-bold transition-all">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>