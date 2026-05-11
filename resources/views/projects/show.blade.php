<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->name }} - Task Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 p-8 text-gray-900">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex justify-between items-center bg-white p-6 rounded-lg shadow">
            <div>
                <a href="{{ route('projects.index') }}" class="text-blue-500 text-sm hover:underline">← Back to Projects</a>
                <h1 class="text-3xl font-bold mt-2 text-gray-800">{{ $project->name }}</h1>
            </div>
            <div class="text-right">
                <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-bold uppercase">
                    Project Details
                </span>
            </div>
        </div>

        <div class="bg-white p-6 mb-8 rounded-lg shadow border-l-4 border-blue-500">
            <h2 class="text-sm font-semibold text-gray-500 uppercase mb-1">Description</h2>
            <p class="text-gray-700 leading-relaxed">{{ $project->description ?? 'No description provided.' }}</p>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-lg border">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Tasks Management</h2>
            
            {{-- Standard Livewire syntax used for stability --}}
            @livewire('task-manager', ['project' => $project])
        </div>
    </div>

    @livewireScripts
</body>
</html>