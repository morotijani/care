    </main>
    <footer class="px-4 py-3 border-top bg-white text-muted d-flex flex-wrap justify-content-between align-items-center small">
        <span>&copy; <?= date('Y'); ?> Care That Feels Like Home — Protected Staff &amp; Client Portal (Provider ID 1496785)</span>
        <span>HIPAA Privacy &amp; Policy 13 Compliant • AES-256-GCM Encrypted Vault</span>
    </footer>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var btn = document.getElementById('portalToggleBtn');
        var sb  = document.getElementById('portalSidebar');
        var bd  = document.getElementById('portalBackdrop');
        if (btn && sb && bd) {
            btn.addEventListener('click', function () {
                sb.classList.toggle('show');
                bd.classList.toggle('show');
            });
            bd.addEventListener('click', function () {
                sb.classList.remove('show');
                bd.classList.remove('show');
            });
        }
        var toast = document.getElementById('temporary');
        if (toast) {
            setTimeout(function () { toast.classList.remove('show'); }, 8000);
        }
    })();
</script>
</body>
</html>
