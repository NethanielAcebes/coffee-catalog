<?php
$siteTitle = "Coff Cafe Menu";
$cafeName = "Coff Cafe";

$menu = [
    ["name" => "Americano", "icon" => "☕", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 40, "bestseller" => false],
    ["name" => "Americano", "icon" => "☕", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 35, "bestseller" => false],
    ["name" => "Cafe Latte", "icon" => "🥛", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 22, "bestseller" => true],
    ["name" => "Cafe Latte", "icon" => "🥛", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 18, "bestseller" => false],
    ["name" => "Spanish Latte", "icon" => "🍮", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 4, "bestseller" => true],
    ["name" => "Caramel Macchiato", "icon" => "🍯", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 9, "bestseller" => false],
    ["name" => "Caramel Macchiato", "icon" => "🍯", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 0, "bestseller" => false],
    ["name" => "Mocha", "icon" => "🍫", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 12, "bestseller" => false],
    ["name" => "Mocha", "icon" => "🍫", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 3, "bestseller" => false],
    ["name" => "Matcha Latte", "icon" => "🍵", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 15, "bestseller" => false],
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

$types = ["All", "Hot", "Iced"];
$selected = $_GET["type"] ?? "All";
if (!in_array($selected, $types, true)) {
    $selected = "All";
}

usort($menu, function ($a, $b) {
    return ($a["stock"] === 0) <=> ($b["stock"] === 0);
});

$groups = ["Hot" => "🔥 Hot Drinks", "Iced" => "🧊 Iced Drinks"];

require 'header.php';
?>

<section class="text-center mb-8">
    <h2 class="text-3xl font-extrabold">Today's Menu</h2>
    <p class="mt-2 text-stone-400">
        16 oz <span class="text-amber-400 font-bold"><?= formatPeso(79) ?></span>
        &nbsp;·&nbsp;
        22 oz <span class="text-amber-400 font-bold"><?= formatPeso(109) ?></span>
    </p>
</section>

<nav class="flex justify-center gap-3 mb-10">
    <?php foreach ($types as $type): ?>
        <a href="?type=<?= $type ?>" class="px-5 py-2 rounded-full text-sm font-semibold border transition <?= $selected === $type ? "bg-amber-400 text-stone-900 border-amber-400" : "border-stone-600 text-stone-300 hover:border-amber-400 hover:text-amber-400" ?>"><?= $type ?></a>
    <?php endforeach; ?>
</nav>

<?php foreach ($groups as $groupType => $groupTitle): ?>
    <?php if ($selected !== "All" && $selected !== $groupType) { continue; } ?>
    <section class="mb-12">
        <h3 class="text-xl font-bold mb-5 pb-2 border-b border-stone-700"><?= $groupTitle ?></h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($menu as $entry): ?>
                <?php
                if ($entry["category"] !== $groupType) {
                    continue;
                }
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
                ?>
                <div class="relative bg-stone-900 border border-stone-700 rounded-2xl p-6 flex flex-col gap-2 transition duration-300 hover:-translate-y-1 hover:border-amber-400 hover:shadow-[0_0_24px_rgba(251,191,36,0.25)] <?= $entry["stock"] === 0 ? "opacity-60" : "" ?>">
                    <div class="flex justify-between items-center">
                        <span class="text-3xl"><?= $entry["icon"] ?></span>
                        <span class="text-xs font-semibold px-3 py-1 rounded-full <?= $color ?>"><?= $label ?></span>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <h4 class="text-xl font-bold"><?= htmlspecialchars($entry["name"]) ?></h4>
                        <?php if ($entry["bestseller"]): ?>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-400 text-stone-900">⭐ Best Seller</span>
                        <?php endif; ?>
                    </div>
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
        </div>
    </section>
<?php endforeach; ?>

<?php require 'footer.php'; ?>