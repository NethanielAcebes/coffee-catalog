<?php
$siteTitle = "Coff Cafe Menu";
$cafeName = "Coff Cafe";

$menu = [
    ["name" => "Americano", "desc" => "Double espresso shot topped with hot water. Bold and smooth.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 40, "bestseller" => false],
    ["name" => "Cafe Latte", "desc" => "Espresso with steamed milk and a thin layer of microfoam.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 22, "bestseller" => true],
    ["name" => "Caramel Macchiato", "desc" => "Vanilla, steamed milk, espresso and a caramel drizzle on top.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 9, "bestseller" => false],
    ["name" => "Mocha", "desc" => "Espresso, rich chocolate sauce and steamed milk.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 12, "bestseller" => false],
    ["name" => "Matcha Latte", "desc" => "Ceremonial-style matcha whisked with warm milk. Non-coffee.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 14, "bestseller" => false],
    ["name" => "Americano", "desc" => "Double espresso shot over ice and cold water.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 35, "bestseller" => false],
    ["name" => "Cafe Latte", "desc" => "Espresso poured over cold milk and ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 18, "bestseller" => false],
    ["name" => "Spanish Latte", "desc" => "Espresso, milk and sweetened condensed milk over ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 4, "bestseller" => true],
    ["name" => "Caramel Macchiato", "desc" => "Iced vanilla milk, espresso and caramel drizzle.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 0, "bestseller" => false],
    ["name" => "Mocha", "desc" => "Espresso, chocolate sauce and cold milk over ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 3, "bestseller" => false],
    ["name" => "Matcha Latte", "desc" => "Matcha shaken with cold milk and ice. Non-coffee.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 15, "bestseller" => false],
];

$addons = [
    ["name" => "Extra Espresso Shot", "price" => 20],
    ["name" => "Oat Milk", "price" => 25],
    ["name" => "Caramel Drizzle", "price" => 15],
    ["name" => "Whipped Cream", "price" => 15],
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

$groups = [
    "Hot" => ["title" => "Hot Drinks", "note" => "Served in 16 oz and 22 oz cups"],
    "Iced" => ["title" => "Iced Drinks", "note" => "Served in 16 oz and 22 oz cups"],
];

$visibleGroups = $selected === "All" ? $groups : [$selected => $groups[$selected]];

require 'header.php';
?>

<section class="text-center mb-8">
    <h2 class="text-4xl font-black uppercase tracking-widest">Menu</h2>
    <p class="mt-2 text-stone-400">16 oz <?= formatPeso(79) ?> &nbsp;|&nbsp; 22 oz <?= formatPeso(109) ?></p>
</section>

<nav class="flex justify-center gap-3 mb-10">
    <?php foreach ($types as $type): ?>
        <a href="?type=<?= $type ?>" class="px-5 py-2 rounded-full text-sm font-semibold border transition <?= $selected === $type ? "bg-amber-400 text-stone-900 border-amber-400" : "border-stone-600 text-stone-300 hover:border-amber-400 hover:text-amber-400" ?>"><?= $type ?></a>
    <?php endforeach; ?>
</nav>

<div class="grid grid-cols-1 <?= $selected === "All" ? "lg:grid-cols-2" : "" ?> gap-6 mb-6">
    <?php foreach ($visibleGroups as $groupType => $group): ?>
        <section class="bg-stone-900 border border-stone-700 rounded-3xl p-6 sm:p-8">
            <h3 class="text-center text-2xl font-black uppercase tracking-widest text-amber-400"><?= $group["title"] ?></h3>
            <p class="text-center text-xs text-stone-500 mt-1 mb-6"><?= $group["note"] ?></p>
            <div class="divide-y divide-stone-800">
                <?php foreach ($menu as $entry): ?>
                    <?php
                    if ($entry["category"] !== $groupType) {
                        continue;
                    }
                    if ($entry["stock"] === 0) {
                        $label = "Out of Stock";
                        $color = "text-red-400";
                    } elseif ($entry["stock"] <= 5) {
                        $label = "Low Stock";
                        $color = "text-amber-300";
                    } else {
                        $label = "In Stock";
                        $color = "text-green-400";
                    }
                    ?>
                    <div class="py-4 flex justify-between gap-4 <?= $entry["stock"] === 0 ? "opacity-50" : "" ?>">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-bold text-lg"><?= htmlspecialchars($entry["name"]) ?></h4>
                                <?php if ($entry["bestseller"]): ?>
                                    <span class="text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 rounded bg-amber-400 text-stone-900">Best Seller</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-stone-400 mt-1"><?= htmlspecialchars($entry["desc"]) ?></p>
                            <p class="text-xs font-semibold mt-2 <?= $color ?>"><?= $label ?> &middot; <?= $entry["stock"] ?> left</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm text-stone-400">16 oz <span class="font-bold text-amber-400"><?= formatPeso($entry["price"]) ?></span></p>
                            <p class="text-sm text-stone-400 mt-1">22 oz <span class="font-bold text-amber-400"><?= formatPeso($entry["price22"]) ?></span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<section class="bg-stone-900 border border-stone-700 rounded-3xl p-6 sm:p-8">
    <h3 class="text-center text-2xl font-black uppercase tracking-widest text-amber-400">Add-ons</h3>
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-10 divide-y divide-stone-800 sm:divide-y-0">
        <?php foreach ($addons as $addon): ?>
            <div class="flex justify-between py-3 sm:border-b sm:border-stone-800">
                <span><?= htmlspecialchars($addon["name"]) ?></span>
                <span class="font-bold text-amber-400">+<?= formatPeso($addon["price"]) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'footer.php'; ?>