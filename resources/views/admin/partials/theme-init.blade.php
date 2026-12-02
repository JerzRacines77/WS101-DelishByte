<script>
    // Admin dark mode is remembered in this browser only (separate from the shop's setting).
    try {
        if (localStorage.getItem('admin-theme') === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    } catch (e) {}
</script>
