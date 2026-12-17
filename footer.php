        <div id="end-sentinel"></div>
    </main>
    <style>
        #site-footer {
            opacity: 0;
            transform: translateY(100%);
            pointer-events: none;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        #site-footer.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
    <?php
    $footerLinks = [
        ["label" => "GitHub", "url" => "https://github.com/NethanielAcebes/coffee-catalog"],
        ["label" => "Portfolio", "url" => "https://nethanielacebes.github.io/portfolio/"],
        ["label" => "Personal Email", "url" => "mailto:nethaniel.acebes@gmail.com"],
        ["label" => "School Email", "url" => "mailto:ndacebes@student.apc.edu.ph"],
    ];
    ?>
    <footer id="site-footer" class="fixed bottom-0 inset-x-0 z-20 bg-black">
        <div class="hazard h-2"></div>
        <div class="max-w-5xl mx-auto px-4 py-5 text-center font-tech">
            <nav class="flex flex-wrap justify-center gap-x-8 gap-y-2 text-xs sm:text-sm tracking-widest uppercase">
                <?php foreach ($footerLinks as $link): ?>
                    <a href="<?= $link["url"] ?>" target="_blank" rel="noopener" class="text-neutral-400 hover:text-yellow-400 transition"><?= $link["label"] ?></a>
                <?php endforeach; ?>
            </nav>
            <p class="mt-3 text-xs text-neutral-500">&copy; <?= date('Y') ?> <?= htmlspecialchars($cafeName) ?> | Nethaniel Acebes | IT252 | Built with PHP and Tailwind CSS</p>
        </div>
    </footer>
    <script>
        const footer = document.getElementById("site-footer");
        const sentinel = document.getElementById("end-sentinel");
        const observer = new IntersectionObserver(function (entries) {
            footer.classList.toggle("show", entries[0].isIntersecting);
        });
        observer.observe(sentinel);

        const menuContent = document.getElementById("menu-content");
        document.querySelectorAll("[data-tab]").forEach(function (link) {
            link.addEventListener("click", function (event) {
                if (event.ctrlKey || event.metaKey || event.shiftKey) {
                    return;
                }
                event.preventDefault();
                menuContent.classList.add("fade-out");
                setTimeout(function () {
                    window.location.href = link.href;
                }, 300);
            });
        });
        window.addEventListener("pageshow", function () {
            menuContent.classList.remove("fade-out");
        });
    </script>
</body>
</html>