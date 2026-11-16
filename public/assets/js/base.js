document.addEventListener('submit', function (event) {
    var message = event.target.getAttribute('data-confirm');

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

document.addEventListener('change', function (event) {
    var input = event.target;

    if (!input.matches('input[type="file"][data-preview]')) {
        return;
    }

    var target = document.querySelector(input.getAttribute('data-preview'));

    if (target && input.files && input.files[0]) {
        target.src = URL.createObjectURL(input.files[0]);
    }
});

document.addEventListener('change', function (event) {
    var field = event.target;

    if (!field.matches('[data-autosubmit]')) {
        return;
    }

    var form = field.form || document.getElementById(field.getAttribute('form'));

    if (form) {
        form.requestSubmit();
    }
});

document.addEventListener('click', function (event) {
    var link = event.target.closest('[data-tab-target]');

    if (!link) {
        return;
    }

    var tab = document.querySelector(link.getAttribute('data-tab-target'));

    if (tab && window.bootstrap) {
        window.bootstrap.Tab.getOrCreateInstance(tab).show();
    }
});

document.querySelectorAll('.app-toast').forEach(function (toast) {
    var delay = parseInt(toast.getAttribute('data-autoclose'), 10) || 5000;
    var remaining = delay;
    var started = 0;
    var timer = null;

    toast.style.setProperty('--toast-time', delay + 'ms');

    function close() {
        window.clearTimeout(timer);
        toast.classList.add('is-leaving');
        window.setTimeout(function () {
            toast.remove();
        }, 250);
    }

    function start() {
        started = Date.now();
        timer = window.setTimeout(close, remaining);
    }

    function pause() {
        window.clearTimeout(timer);
        remaining -= Date.now() - started;
    }

    toast.addEventListener('mouseenter', pause);
    toast.addEventListener('mouseleave', start);
    toast.querySelector('.app-toast__close').addEventListener('click', close);

    start();
});
