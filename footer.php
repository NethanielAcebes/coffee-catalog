        <div id="end-bottom"></div>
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
    <footer id="site-footer" class="fixed bottom-0 inset-x-0 z-20 bg-black">
        <div class="hazard h-2"></div>
        <div class="max-w-5xl mx-auto px-4 py-5 text-center font-tech">
            <p class="text-xs text-neutral-500">&copy; <?= date('Y') ?> <?= htmlspecialchars($shop) ?> | Nethaniel Acebes | IT252 | Built with PHP and Tailwind CSS</p>
        </div>
    </footer>
    <script>
        const footer = document.getElementById("site-footer");
        const bottom = document.getElementById("end-bottom");
        const watcher = new IntersectionObserver(function (entries) {
            footer.classList.toggle("show", entries[0].isIntersecting);
        });
        watcher.observe(bottom);

        const content = document.getElementById("menu-content");
        document.querySelectorAll("[data-tab]").forEach(function (link) {
            link.addEventListener("click", function (event) {
                if (event.ctrlKey || event.metaKey || event.shiftKey) {
                    return;
                }
                event.preventDefault();
                content.classList.add("fade-out");
                setTimeout(function () {
                    window.location.href = link.href;
                }, 300);
            });
        });
        window.addEventListener("pageshow", function () {
            content.classList.remove("fade-out");
        });
    </script>
</body>
</html>