<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-950 text-stone-100 min-h-screen flex flex-col">
    <header class="bg-stone-900 border-b-4 border-amber-400 shadow-lg">
        <div class="max-w-5xl mx-auto px-4 py-6 text-center">
            <h1 class="text-4xl font-black uppercase tracking-widest text-amber-400">☕ <?= htmlspecialchars($cafeName) ?></h1>
        </div>
    </header>
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 py-8">