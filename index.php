<?php
$title = "Coff Cafe Menu";
$shop = "Coff Cafe";

$items = [
    ["name" => "Americano", "desc" => "Double espresso shot topped with hot water. Bold and smooth.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 40, "best" => false],
    ["name" => "Cafe Latte", "desc" => "Espresso with steamed milk and a thin layer of microfoam.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 22, "best" => true],
    ["name" => "Caramel Macchiato", "desc" => "Vanilla, steamed milk, espresso and a caramel drizzle on top.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 9, "best" => false],
    ["name" => "Mocha", "desc" => "Espresso, rich chocolate sauce and steamed milk.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 12, "best" => false],
    ["name" => "Matcha Latte", "desc" => "Ceremonial-style matcha whisked with warm milk. Non-coffee.", "category" => "Hot", "price" => 79, "price22" => 109, "stock" => 14, "best" => false],
    ["name" => "Americano", "desc" => "Double espresso shot over ice and cold water.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 35, "best" => false],
    ["name" => "Cafe Latte", "desc" => "Espresso poured over cold milk and ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 18, "best" => false],
    ["name" => "Spanish Latte", "desc" => "Espresso, milk and sweetened condensed milk over ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 4, "best" => true],
    ["name" => "Caramel Macchiato", "desc" => "Iced vanilla milk, espresso and caramel drizzle.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 0, "best" => false],
    ["name" => "Mocha", "desc" => "Espresso, chocolate sauce and cold milk over ice.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 3, "best" => false],
    ["name" => "Matcha Latte", "desc" => "Matcha shaken with cold milk and ice. Non-coffee.", "category" => "Iced", "price" => 79, "price22" => 109, "stock" => 15, "best" => false],
];

$extras = [
    ["name" => "Extra Espresso Shot", "price" => 20],
    ["name" => "Oat Milk", "price" => 25],
    ["name" => "Caramel Drizzle", "price" => 15],
    ["name" => "Whipped Cream", "price" => 15],
];

function formatPrice($value)
{
    return "₱" . number_format($value, 2);
}

function getSummary($items)
{
    $total = ["drinks" => count($items), "available" => 0, "low" => 0];
    foreach ($items as $item) {
        $total["available"] += $item["stock"];
        if ($item["stock"] <= 5) {
            $total["low"]++;
        }
    }
    return $total;
}

$summary = getSummary($items);

$tabs = ["All", "Hot", "Iced"];
$current = $_GET["type"] ?? "All";
if (!in_array($current, $tabs, true)) {
    $current = "All";
}

usort($items, function ($a, $b) {
    return ($a["stock"] === 0) <=> ($b["stock"] === 0);
});

$sections = [
    "Hot" => ["title" => "Hot Drinks", "note" => "Served in 16 oz and 22 oz cups"],
    "Iced" => ["title" => "Iced Drinks", "note" => "Served in 16 oz and 22 oz cups"],
];

$show = $current === "All" ? $sections : [$current => $sections[$current]];

require 'header.php';
?>

<section class="text-center mb-8">
    <h2 class="skew-box font-display text-6xl sm:text-7xl text-white"><span>Menu</span></h2>
    <p class="mt-3 font-tech text-sm text-neutral-400">16 OZ <span class="text-yellow-400"><?= formatPrice(79) ?></span> // 22 OZ <span class="text-yellow-400"><?= formatPrice(109) ?></span></p>
</section>

<nav class="flex justify-center gap-4 mb-10">
    <?php foreach ($tabs as $tab): ?>
        <a href="?type=<?= $tab ?>" data-tab class="skew-box font-display text-lg px-7 py-1 border-2 transition <?= $current === $tab ? "bg-yellow-400 text-black border-yellow-400" : "border-neutral-600 text-neutral-300 hover:border-yellow-400 hover:text-yellow-400" ?>"><span><?= $tab ?></span></a>
    <?php endforeach; ?>
</nav>

<div id="menu-content">
<div class="grid grid-cols-1 <?= $current === "All" ? "lg:grid-cols-2" : "" ?> gap-6 mb-6">
    <?php foreach ($show as $type => $section): ?>
        <section class="cut edge bg-neutral-900 p-6 sm:p-8 pl-8 sm:pl-10">
            <div class="flex items-center gap-3">
                <h3 class="skew-box font-display text-2xl bg-yellow-400 text-black px-4"><span><?= $section["title"] ?></span></h3>
                <div class="flex-1 h-px bg-neutral-700"></div>
            </div>
            <p class="font-tech text-xs text-neutral-500 mt-2 mb-4"><?= strtoupper($section["note"]) ?></p>
            <div class="divide-y divide-neutral-800">
                <?php foreach ($items as $item): ?>
                    <?php
                    if ($item["category"] !== $type) {
                        continue;
                    }
                    if ($item["stock"] === 0) {
                        $status = "Out of Stock";
                        $badge = "bg-red-500 text-black";
                    } elseif ($item["stock"] <= 5) {
                        $status = "Low Stock";
                        $badge = "bg-yellow-400 text-black";
                    } else {
                        $status = "In Stock";
                        $badge = "bg-lime-400 text-black";
                    }
                    ?>
                    <div class="py-4 flex justify-between gap-4 <?= $item["stock"] === 0 ? "opacity-50" : "" ?>">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-display text-2xl leading-none"><?= htmlspecialchars($item["name"]) ?></h4>
                                <?php if ($item["best"]): ?>
                                    <span class="skew-box font-display text-xs bg-cyan-400 text-black px-2 shadow-[0_0_12px_rgba(34,211,238,0.7)]"><span>Best Seller</span></span>
                                <?php endif; ?>
                            </div>
                            <p class="font-tech text-xs text-neutral-400 mt-2"><?= htmlspecialchars($item["desc"]) ?></p>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="skew-box font-display text-xs px-2 <?= $badge ?>"><span><?= $status ?></span></span>
                                <span class="font-tech text-xs text-neutral-500"><?= $item["stock"] ?> LEFT</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0 font-tech text-sm">
                            <p class="text-neutral-500">16 OZ <span class="text-yellow-400 font-bold"><?= formatPrice($item["price"]) ?></span></p>
                            <p class="text-neutral-500 mt-1">22 OZ <span class="text-yellow-400 font-bold"><?= formatPrice($item["price22"]) ?></span></p>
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
        <?php foreach ($extras as $extra): ?>
            <div class="flex justify-between py-3 border-b border-neutral-800 font-tech text-sm">
                <span class="text-neutral-300"><?= strtoupper(htmlspecialchars($extra["name"])) ?></span>
                <span class="text-yellow-400 font-bold">+<?= formatPrice($extra["price"]) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
</div>

<?php require 'footer.php'; ?>