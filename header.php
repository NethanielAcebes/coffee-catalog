<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@1,700;1,900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0a0a0a;
            background-image: radial-gradient(#1d1d1d 1px, transparent 1px);
            background-size: 14px 14px;
        }
        .font-display {
            font-family: 'Barlow Condensed', 'Arial Narrow', sans-serif;
            font-style: italic;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .font-tech {
            font-family: 'Share Tech Mono', 'Consolas', monospace;
        }
        .hazard {
            background: repeating-linear-gradient(-45deg, #facc15 0 12px, #0a0a0a 12px 24px);
        }
        .cut {
            clip-path: polygon(0 0, calc(100% - 26px) 0, 100% 26px, 100% 100%, 26px 100%, 0 calc(100% - 26px));
        }
        .edge {
            box-shadow: inset 5px 0 0 #facc15;
        }
        .skew-box {
            display: inline-block;
            transform: skewX(-14deg);
        }
        .skew-box > span {
            display: inline-block;
            transform: skewX(14deg);
        }
        #menu-content {
            animation: fadeIn 0.6s ease backwards;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        #menu-content.fade-out {
            opacity: 0;
            transform: translateY(10px);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="text-stone-100 min-h-screen flex flex-col">
    <div class="sticky top-0 z-30 shadow-lg shadow-black">
        <header class="bg-black">
            <div class="max-w-5xl mx-auto px-4 py-3 text-center">
                <h1 class="skew-box font-display text-4xl text-yellow-400 bg-black px-3"><span><?= htmlspecialchars($cafeName) ?></span></h1>
            </div>
            <div class="hazard h-2"></div>
        </header>
        <div class="bg-neutral-900 border-b border-neutral-800">
            <div class="max-w-5xl mx-auto px-4 py-2 flex flex-wrap justify-center gap-x-6 gap-y-1 font-tech text-xs sm:text-sm text-neutral-400">
                <span>DRINKS <strong class="text-yellow-400"><?= $stats["products"] ?></strong></span>
                <span class="text-neutral-700">//</span>
                <span>TOTAL AVAILABLE ITEMS <strong class="text-yellow-400"><?= $stats["unitsLeft"] ?></strong></span>
                <span class="text-neutral-700">//</span>
                <span>LOW OR OUT OF STOCK <strong class="text-yellow-400"><?= $stats["needRestock"] ?></strong></span>
            </div>
        </div>
    </div>
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 pt-8 pb-28">