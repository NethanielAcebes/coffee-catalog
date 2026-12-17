<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-950 text-stone-100 min-h-screen flex flex-col">
    <div class="sticky top-0 z-30 shadow-lg">
        <header class="bg-stone-900 border-b-4 border-amber-400">
            <div class="max-w-5xl mx-auto px-4 py-4 text-center">
                <h1 class="text-3xl font-black uppercase tracking-widest text-amber-400"><?= htmlspecialchars($cafeName) ?></h1>
            </div>
        </header>
        <div class="bg-stone-800 border-b border-stone-700">
            <div class="max-w-5xl mx-auto px-4 py-2 flex flex-wrap justify-center gap-x-8 gap-y-1 text-sm text-stone-300">
                <span>Drinks: <strong class="text-amber-400"><?= $stats["products"] ?></strong></span>
                <span>Total Available Items: <strong class="text-amber-400"><?= $stats["unitsLeft"] ?></strong></span>
                <span>Low or Out of Stock: <strong class="text-amber-400"><?= $stats["needRestock"] ?></strong></span>
            </div>
        </div>
    </div>
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 pt-8 pb-28">