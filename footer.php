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
    <footer id="site-footer" class="fixed bottom-0 inset-x-0 z-20 bg-stone-900 border-t-4 border-amber-400 text-stone-400 text-sm">
        <div class="max-w-5xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-1">
            <p>Made by Nethaniel Acebes</p>
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($cafeName) ?></p>
        </div>
    </footer>
    <script>
        const footer = document.getElementById("site-footer");
        const sentinel = document.getElementById("end-sentinel");
        const observer = new IntersectionObserver(function (entries) {
            footer.classList.toggle("show", entries[0].isIntersecting);
        });
        observer.observe(sentinel);
    </script>
</body>
</html>