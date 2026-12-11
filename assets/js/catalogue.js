(function () {
    'use strict';

    var grid = document.querySelector('[data-catalogue]');

    if (!grid) {
        return;
    }

    var search = document.querySelector('[data-catalogue-search]');
    var category = document.querySelector('[data-filtre-categorie]');
    var stock = document.querySelector('[data-filtre-stock]');
    var sort = document.querySelector('[data-filtre-tri]');
    var reset = document.querySelector('[data-filtre-reset]');
    var toggle = document.querySelector('[data-filtre-toggle]');
    var panel = document.querySelector('[data-filtres]');
    var countEl = document.querySelector('[data-catalogue-count]');
    var emptyEl = document.querySelector('[data-catalogue-empty]');

    var cards = Array.prototype.map.call(
        grid.querySelectorAll('[data-produit]'),
        function (element, index) {
            return {
                element: element,
                order: index,
                price: parseFloat(element.getAttribute('data-prix')) || 0,
                text: normalize(element.getAttribute('data-search') || ''),
                category: element.getAttribute('data-categorie') || '',
                inStock: element.getAttribute('data-stock') === '1'
            };
        }
    );

    function normalize(value) {
        return value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function matches(card) {
        if (search && search.value.trim() !== '') {
            if (card.text.indexOf(normalize(search.value.trim())) === -1) {
                return false;
            }
        }

        if (category && category.value !== '' && card.category !== category.value) {
            return false;
        }

        if (stock && stock.value !== '') {
            if (stock.value === '1' && !card.inStock) {
                return false;
            }

            if (stock.value === '0' && card.inStock) {
                return false;
            }
        }

        return true;
    }

    function render() {
        var ordered = cards.slice();

        if (sort && sort.value !== '') {
            ordered.sort(function (a, b) {
                return sort.value === 'asc' ? a.price - b.price : b.price - a.price;
            });
        } else {
            ordered.sort(function (a, b) {
                return a.order - b.order;
            });
        }

        var visible = 0;

        ordered.forEach(function (card) {
            var match = matches(card);

            card.element.hidden = !match;
            grid.appendChild(card.element);

            if (match) {
                visible++;
            }
        });

        if (countEl) {
            countEl.textContent = visible +
                (visible > 1 ? ' pièces disponibles' : ' pièce disponible');
        }

        if (emptyEl) {
            emptyEl.hidden = visible !== 0;
        }
    }

    if (search) {
        search.addEventListener('input', render);
    }

    [category, stock, sort].forEach(function (field) {
        if (field) {
            field.addEventListener('change', render);
        }
    });

    if (reset) {
        reset.addEventListener('click', function () {
            if (search) {
                search.value = '';
            }

            if (category) {
                category.value = '';
            }

            if (stock) {
                stock.value = '';
            }

            if (sort) {
                sort.value = '';
            }

            render();
        });
    }

    if (toggle && panel) {
        toggle.addEventListener('click', function () {
            var open = panel.classList.toggle('ouvert');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    render();
})();
