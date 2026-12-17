<?php
$siteTitle = "Coff Cafe Menu";
$cafeName = "Coff Cafe";

$menu = [
    ["name" => "Americano", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 40],
    ["name" => "Americano", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 35],
    ["name" => "Cafe Latte", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 22],
    ["name" => "Cafe Latte", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 18],
    ["name" => "Spanish Latte", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 4],
    ["name" => "Caramel Macchiato", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 9],
    ["name" => "Caramel Macchiato", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 0],
    ["name" => "Mocha", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 12],
    ["name" => "Mocha", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 3],
    ["name" => "Matcha Latte", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 15],
];

function formatPeso($value)
{
    return "₱" . number_format($value, 2);
}

function getMenuSummary($menu)
{
    $result = ["products" => count($menu), "unitsLeft" => 0, "needRestock" => 0];
    foreach ($menu as $entry) {
        $result["unitsLeft"] += $entry["stock"];
        if ($entry["stock"] <= 5) {
            $result["needRestock"]++;
        }
    }
    return $result;
}

$stats = getMenuSummary($menu);

require 'header.php';
?>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
    <div class="bg-stone-900 border border-stone-700 rounded-2xl p-5 text-center">
        <p class="text-sm text-stone-400">Drinks on Menu</p>
        <p class="text-3xl font-bold text-amber-400"><?= $stats["products"] ?></p>
    </div>
    <div class="bg-stone-900 border border-stone-700 rounded-2xl p-5 text-center">
        <p class="text-sm text-stone-400">Total Available Items</p>
        <p class="text-3xl font-bold text-amber-400"><?= $stats["unitsLeft"] ?></p>
    </div>
    <div class="bg-stone-900 border border-stone-700 rounded-2xl p-5 text-center">
        <p class="text-sm text-stone-400">Low or Out of Stock</p>
        <p class="text-3xl font-bold text-amber-400"><?= $stats["needRestock"] ?></p>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($menu as $entry): ?>
        <?php
        if ($entry["stock"] === 0) {
            $label = "Out of Stock";
            $color = "bg-red-500/20 text-red-400";
        } elseif ($entry["stock"] <= 5) {
            $label = "Low Stock";
            $color = "bg-amber-400/20 text-amber-300";
        } else {
            $label = "In Stock";
            $color = "bg-green-500/20 text-green-400";
        }
        $tempColor = $entry["category"] === "Hot" ? "bg-orange-500/20 text-orange-400" : "bg-sky-500/20 text-sky-300";
        ?>
        <div class="bg-stone-900 border border-stone-700 hover:border-amber-400 rounded-2xl p-6 transition flex flex-col gap-2 <?= $entry["stock"] === 0 ? "opacity-60" : "" ?>">
            <div class="flex justify-between">
                <span class="text-xs font-semibold px-3 py-1 rounded-full <?= $tempColor ?>"><?= $entry["category"] === "Hot" ? "🔥 Hot" : "🧊 Iced" ?></span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full <?= $color ?>"><?= $label ?></span>
            </div>
            <h2 class="text-xl font-bold mt-1"><?= htmlspecialchars($entry["name"]) ?></h2>
            <div class="grid grid-cols-2 gap-3 mt-2">
                <div class="bg-stone-800 rounded-xl p-3 text-center">
                    <p class="text-xs text-stone-400">16 oz</p>
                    <p class="text-lg font-bold text-amber-400"><?= formatPeso($entry["price"]) ?></p>
                </div>
                <div class="bg-stone-800 rounded-xl p-3 text-center">
                    <p class="text-xs text-stone-400">22 oz</p>
                    <p class="text-lg font-bold text-amber-400"><?= formatPeso($entry["price22"]) ?></p>
                </div>
            </div>
            <p class="text-sm text-stone-400 mt-1"><?= $entry["stock"] ?> left</p>
        </div>
    <?php endforeach; ?>
</section>

<?php require 'footer.php'; ?>