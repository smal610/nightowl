<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightOwl Workspace</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="text-xl font-bold tracking-tight text-slate-900 flex items-center">
                    <span class="bg-slate-900 text-white p-1.5 rounded-md mr-2 text-sm">🦉</span> NightOwl
                </span>
                <span class="text-xs px-2.5 py-1 bg-slate-100 text-slate-600 rounded-full font-medium">Enterprise Suite</span>
            </div>
            <div class="flex items-center space-x-6 text-sm font-medium text-slate-600">
                <a href="/tasks" class="text-slate-900 border-b-2 border-slate-900 py-5">Overview Matrix</a>
                <a href="/tasks/create" class="hover:text-slate-900 transition py-5">Allocate Resource</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <?= $this->renderSection('content') ?>
    </main>

</body>
</html>