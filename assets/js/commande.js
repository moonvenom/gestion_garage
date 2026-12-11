(function () {
    'use strict';

    var root = document.querySelector('[data-checkout]');

    if (!root) {
        return;
    }

    var select = root.querySelector('[data-lieu-select]');
    var livraisonEl = root.querySelector('[data-livraison]');
    var totalEl = root.querySelector('[data-total]');
    var sousTotal = parseFloat(root.getAttribute('data-sous-total')) || 0;

    function format(amount) {
        return amount
            .toLocaleString('fr-FR')
            .replace(/\u202f|\u00a0/g, ' ') + ' Ar';
    }

    function update() {
        if (!select) {
            return;
        }

        var option = select.options[select.selectedIndex];
        var frais = option ? parseFloat(option.getAttribute('data-frais')) || 0 : 0;

        if (livraisonEl) {
            livraisonEl.textContent = format(frais);
        }

        if (totalEl) {
            totalEl.textContent = format(sousTotal + frais);
        }
    }

    if (select) {
        select.addEventListener('change', update);
        update();
    }
})();
