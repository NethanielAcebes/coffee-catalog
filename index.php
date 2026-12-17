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
    <h2 class="skew-box font-display text-6xl sm:text-7xl text-white"><span>Menu</span></h2>
    <p class="mt-3 font-tech text-sm text-neutral-400">16 OZ <span class="text-yellow-400"><?= formatPeso(79) ?></span> // 22 OZ <span class="text-yellow-400"><?= formatPeso(109) ?></span></p>
</section>

<nav class="flex justify-center gap-4 mb-10">
    <?php foreach ($types as $type): ?>
        <a href="?type=<?= $type ?>" data-tab class="skew-box font-display text-lg px-7 py-1 border-2 transition <?= $selected === $type ? "bg-yellow-400 text-black border-yellow-400" : "border-neutral-600 text-neutral-300 hover:border-yellow-400 hover:text-yellow-400" ?>"><span><?= $type ?></span></a>
    <?php endforeach; ?>
</nav>

<div id="menu-content">
<div class="grid grid-cols-1 <?= $selected === "All" ? "lg:grid-cols-2" : "" ?> gap-6 mb-6">
    <?php foreach ($visibleGroups as $groupType => $group): ?>
        <section class="cut edge bg-neutral-900 p-6 sm:p-8 pl-8 sm:pl-10">
            <div class="flex items-center gap-3">
                <h3 class="skew-box font-display text-2xl bg-yellow-400 text-black px-4"><span><?= $group["title"] ?></span></h3>
                <div class="flex-1 h-px bg-neutral-700"></div>
            </div>
            <p class="font-tech text-xs text-neutral-500 mt-2 mb-4"><?= strtoupper($group["note"]) ?></p>
            <div class="divide-y divide-neutral-800">
                <?php foreach ($menu as $entry): ?>
                    <?php
                    if ($entry["category"] !== $groupType) {
                        continue;
                    }
                    if ($entry["stock"] === 0) {
                        $label = "Out of Stock";
                        $color = "bg-red-500 text-black";
                    } elseif ($entry["stock"] <= 5) {
                        $label = "Low Stock";
                        $color = "bg-yellow-400 text-black";
                    } else {
                        $label = "In Stock";
                        $color = "bg-lime-400 text-black";
                    }
                    ?>
                    <div class="py-4 flex justify-between gap-4 <?= $entry["stock"] === 0 ? "opacity-50" : "" ?>">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-display text-2xl leading-none"><?= htmlspecialchars($entry["name"]) ?></h4>
                                <?php if ($entry["bestseller"]): ?>
                                    <span class="skew-box font-display text-xs bg-cyan-400 text-black px-2 shadow-[0_0_12px_rgba(34,211,238,0.7)]"><span>Best Seller</span></span>
                                <?php endif; ?>
                            </div>
                            <p class="font-tech text-xs text-neutral-400 mt-2"><?= htmlspecialchars($entry["desc"]) ?></p>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="skew-box font-display text-xs px-2 <?= $color ?>"><span><?= $label ?></span></span>
                                <span class="font-tech text-xs text-neutral-500"><?= $entry["stock"] ?> LEFT</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0 font-tech text-sm">
                            <p class="text-neutral-500">16 OZ <span class="text-yellow-400 font-bold"><?= formatPeso($entry["price"]) ?></span></p>
                            <p class="text-neutral-500 mt-1">22 OZ <span class="text-yellow-400 font-bold"><?= formatPeso($entry["price22"]) ?></span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<section class="cut edge bg-neutral-900 p-6 sm:p-8 pl-8 sm:pl-10">
    <div class="flex items-center gap-3">
        <h3 class="skew-box font-display text-2xl bg-yellow-400 text-black px-4"><span>Add-ons</span></h3>
        <div class="flex-1 h-px bg-neutral-700"></div>
    </div>
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-10">
        <?php foreach ($addons as $addon): ?>
            <div class="flex justify-between py-3 border-b border-neutral-800 font-tech text-sm">
                <span class="text-neutral-300"><?= strtoupper(htmlspecialchars($addon["name"])) ?></span>
                <span class="text-yellow-400 font-bold">+<?= formatPeso($addon["price"]) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
</div>

<?php require 'footer.php'; ?>