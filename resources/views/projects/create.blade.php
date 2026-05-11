<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 text-gray-900">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
        <div class="mb-6 flex justify-between items-center border-b pb-4">
            <h2 class="text-2xl font-bold text-blue-600">New Project</h2>
            <a href="{{ route('projects.index') }}" class="text-gray-500 text-sm hover:underline">Cancel</a>
        </div>

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block font-bold mb-2">Project Name</label>
                <input type="text" name="name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" placeholder="Enter project name" required>
            </div>
            <div class="mb-6">
                <label class="block font-bold mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" placeholder="Optional description"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">Save Project</button>
        </form>
    </div>
</body>
</html>