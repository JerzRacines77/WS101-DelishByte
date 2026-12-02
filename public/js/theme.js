// Dark mode is remembered in the browser (localStorage) instead of the PHP session,
// so it needs no server request and works the same on Vercel.
(function () {
    var icon = document.getElementById('icon');

    function apply(dark) {
        document.documentElement.classList.toggle('dark-theme', dark);
        document.body.classList.toggle('dark-theme', dark);

        if (icon) {
            icon.classList.toggle('fa-sun', dark);
            icon.classList.toggle('fa-moon', !dark);
            icon.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }

        try { document.documentElement.style.colorScheme = dark ? 'dark' : 'light'; } catch (error) {}
    }

    var saved = false;
    try { saved = localStorage.getItem('theme') === 'dark'; } catch (e) {}
    apply(saved);

    if (icon) {
        icon.onclick = function () {
            var dark = !document.documentElement.classList.contains('dark-theme');
            apply(dark);
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        };
    }

    window.addEventListener('pageshow', function () {
        var restored = false;
        try { restored = localStorage.getItem('theme') === 'dark'; } catch (e) {}
        apply(restored);
    });
})();
