(function () {
    var sidebar = document.getElementById('adm-sidebar');
    var backdrop = document.getElementById('adm-backdrop');

    if (!sidebar || !backdrop) {
        return;
    }

    function setOpen(open) {
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);

        document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            setOpen(!sidebar.classList.contains('is-open'));
        });
    });

    backdrop.addEventListener('click', function () {
        setOpen(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    window.matchMedia('(min-width: 992px)').addEventListener('change', function (event) {
        if (event.matches) {
            setOpen(false);
        }
    });
})();
