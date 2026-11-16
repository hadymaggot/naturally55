(function () {
    var desktop = window.matchMedia('(min-width: 1025px)');

    function innerHeight(body) {
        var style = getComputedStyle(body);

        return body.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
    }

    function clip() {
        document.querySelectorAll('[data-fit-clip]').forEach(function (box) {
            var items = box.querySelectorAll(box.getAttribute('data-fit-clip'));

            items.forEach(function (item) {
                item.hidden = false;
            });

            if (!desktop.matches) {
                return;
            }

            var limit = box.getBoundingClientRect().bottom - parseFloat(getComputedStyle(box).paddingBottom);
            var hide = false;

            items.forEach(function (item) {
                if (hide || item.getBoundingClientRect().bottom > limit + 0.5) {
                    hide = true;
                    item.hidden = true;
                }
            });
        });
    }

    function gridMetrics(grid) {
        var style = getComputedStyle(grid);
        var columns = style.gridTemplateColumns.split(' ').length;
        var gap = parseFloat(style.rowGap) || 0;
        var ratio = parseFloat(grid.getAttribute('data-media-ratio'));
        var min = parseFloat(grid.getAttribute('data-min-height')) || 200;

        if (ratio) {
            var columnGap = parseFloat(style.columnGap) || 0;
            var columnWidth = (grid.clientWidth - columnGap * (columns - 1)) / columns;
            var body = grid.querySelector('.product-card__body');

            min = (columnWidth * ratio + (body ? body.offsetHeight : 110)) * 0.85;
        }

        var rows = Math.max(1, Math.floor((innerHeight(grid.closest('.cell__body')) + gap) / (min + gap)));

        return {columns: columns, rows: rows, cardHeight: ratio ? min / 0.85 : min};
    }

    function revealSuggestions(grid, columns, cardHeight) {
        var body = grid.closest('.cell__body');
        var box = body.querySelector('[data-suggest]');

        if (!box) {
            return;
        }

        var list = box.querySelector('.product-grid');
        var items = Array.prototype.slice.call(list.children);
        var gap = parseFloat(getComputedStyle(list).rowGap) || 0;

        box.hidden = false;
        list.style.gridTemplateColumns = 'repeat(' + columns + ', minmax(0, 1fr))';
        list.style.setProperty('--card-h', Math.round(cardHeight) + 'px');
        items.forEach(function (item) {
            item.hidden = false;
        });

        var chrome = box.offsetHeight - list.offsetHeight;
        var free = innerHeight(body) - grid.offsetHeight - chrome;
        var rows = Math.floor((free + gap) / (cardHeight + gap));

        if (rows < 1) {
            box.hidden = true;

            return;
        }

        items.forEach(function (item, index) {
            item.hidden = index >= columns * rows;
        });
    }

    function arrange(grid) {
        var cards = Array.prototype.slice.call(grid.children);

        grid.style.gridTemplateColumns = '';

        var box = grid.closest('.cell__body').querySelector('[data-suggest]');

        if (box) {
            box.hidden = true;
        }

        cards.forEach(function (card) {
            card.hidden = false;
            card.style.gridColumn = '';
        });

        if (!desktop.matches) {
            grid.classList.remove('is-sparse');
            grid.style.removeProperty('--rows');

            return;
        }

        var metrics = gridMetrics(grid);
        grid.setAttribute('data-capacity', metrics.columns * metrics.rows);

        var sparse = !grid.hasAttribute('data-fit-grid') && cards.length < metrics.columns * metrics.rows;

        grid.classList.toggle('is-sparse', sparse);

        if (sparse) {
            var rowGap = parseFloat(getComputedStyle(grid).rowGap) || 0;
            var cardHeight = (innerHeight(grid.closest('.cell__body')) + rowGap) / metrics.rows - rowGap;

            grid.style.setProperty('--card-h', Math.round(cardHeight) + 'px');
            grid.style.setProperty('--rows', Math.ceil(cards.length / metrics.columns));
            revealSuggestions(grid, metrics.columns, cardHeight);

            return;
        }

        var shown = Math.min(cards.length, metrics.columns * metrics.rows);

        if (grid.hasAttribute('data-fit-grid') && shown >= metrics.columns) {
            shown = Math.floor(shown / metrics.columns) * metrics.columns;
        }

        cards.forEach(function (card, index) {
            card.hidden = index >= shown;
        });

        grid.style.setProperty('--rows', Math.max(1, Math.ceil(shown / metrics.columns)));

        var remainder = shown % metrics.columns;

        if (remainder) {
            var base = Math.min(3, Math.floor(metrics.columns / remainder));
            var extra = base < 3 ? Math.min(remainder, metrics.columns - base * remainder) : 0;

            for (var i = 0; i < remainder; i++) {
                cards[shown - remainder + i].style.gridColumn = 'span ' + (base + (i < extra ? 1 : 0));
            }
        }
    }

    function arrangeItems(list) {
        var card = list.closest('.cell');

        if (card) {
            card.classList.remove('is-sparse');
        }

        list.classList.remove('fit-stretch');

        var size = desktop.matches ? capacity(list) : 0;
        var full = desktop.matches && list.children.length >= size;

        list.setAttribute('data-capacity', size);
        list.classList.toggle('fit-stretch', full);

        if (card) {
            card.classList.toggle('is-sparse', desktop.matches && !full);
        }
    }

    function capacity(list) {
        var body = list.closest('.cell__body');
        var mode = list.getAttribute('data-fit-list');

        if (mode === 'rows') {
            var head = list.querySelector('thead');
            var row = list.querySelector('tbody tr');

            if (!row) {
                return 0;
            }

            return Math.floor((innerHeight(body) - (head ? head.offsetHeight : 0)) / row.getBoundingClientRect().height);
        }

        if (mode === 'items') {
            var height = parseFloat(list.getAttribute('data-item-height')) || parseFloat(getComputedStyle(list).gridAutoRows);

            return height ? Math.floor(innerHeight(body) / height) : 0;
        }

        var metrics = gridMetrics(list);

        return metrics.columns * metrics.rows;
    }

    function adjust() {
        var list = document.querySelector('[data-fit-list]');

        if (!list || !desktop.matches) {
            return;
        }

        var measured = list.hasAttribute('data-capacity') ? parseInt(list.getAttribute('data-capacity'), 10) : capacity(list);
        var target = Math.max(3, Math.min(60, measured));
        var current = parseInt(list.getAttribute('data-per-page'), 10);

        if (!target || target === current) {
            return;
        }

        var log = [];

        try {
            log = JSON.parse(sessionStorage.getItem('fit-log') || '[]').filter(function (time) {
                return Date.now() - time < 4000;
            });
        } catch (error) {
            log = [];
        }

        if (log.length >= 2) {
            return;
        }

        var url = new URL(window.location.href);
        var first = (parseInt(url.searchParams.get('page') || '1', 10) - 1) * current;

        url.searchParams.set('per_page', target);
        url.searchParams.set('page', Math.floor(first / target) + 1);
        log.push(Date.now());

        try {
            sessionStorage.setItem('fit-log', JSON.stringify(log));
        } catch (error) {
            return;
        }

        window.location.replace(url.toString());
    }

    function run() {
        document.querySelectorAll('[data-fit-grid], [data-fit-list="grid"]').forEach(arrange);
        document.querySelectorAll('[data-fit-list="items"]').forEach(arrangeItems);
        clip();
        adjust();
    }

    var timer;

    document.addEventListener('shown.bs.tab', run);

    document.addEventListener('DOMContentLoaded', run);
    window.addEventListener('load', run);
    window.addEventListener('resize', function () {
        window.clearTimeout(timer);
        timer = window.setTimeout(run, 400);
    });
})();
