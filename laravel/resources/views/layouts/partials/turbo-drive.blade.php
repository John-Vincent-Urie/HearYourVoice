<meta name="turbo-cache-control" content="no-cache">
<script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.13/+esm"></script>
<script>
    document.addEventListener('turbo:load', () => {
        if (!window.bootstrap) {
            return;
        }

        document.querySelectorAll('.navbar-collapse.show').forEach((menu) => {
            bootstrap.Collapse.getOrCreateInstance(menu).hide();
        });
    });
</script>
