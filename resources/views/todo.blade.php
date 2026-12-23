<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TugasKu - To-Do List</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav class="bg-indigo-600 text-white shadow">
        <div class="mx-auto flex max-w-2xl items-center justify-between px-4 py-4">
            <span class="text-xl font-bold">✓ TugasKu</span>
            <span class="text-sm text-indigo-100">{{ now()->format('d/m/Y') }}</span>
        </div>
    </nav>

    <main class="mx-auto max-w-2xl px-4 py-8">
        <h1 class="text-3xl font-bold">Apa rencanamu hari ini?</h1>
        <p class="mb-6 mt-1 text-slate-500">Catat, cari, dan selesaikan satu per satu.</p>

        <livewire:todo-list />
    </main>

    @livewireScripts
</body>
</html>
