<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 text-gray-900">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
        <div class="mb-6 flex justify-between items-center border-b pb-4">
            <h2 class="text-2xl font-bold">Edit Project</h2>
            <a href="{{ route('projects.index') }}" class="text-blue-500 text-sm underline">Back</a>
        </div>

        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block font-bold mb-2">Project Name</label>
                <input type="text" name="name" value="{{ $project->name }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-6">
                <label class="block font-bold mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">{{ $project->description }}</textarea>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition">Update Project</button>
        </form>
    </div>
</body>
</html>