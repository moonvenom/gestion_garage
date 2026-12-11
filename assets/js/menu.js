(function () {
    'use strict';

    var buttons = document.querySelectorAll('[data-menu-toggle]');

    buttons.forEach(function (button) {
        var targetId = button.getAttribute('aria-controls');
        var target = targetId ? document.getElementById(targetId) : null;

        if (!target) {
            return;
        }

        var isStaffSidebar = target.classList.contains('staff__sidebar');

        function openMenu() {
            target.classList.add('ouvert');
            button.setAttribute('aria-expanded', 'true');
            button.setAttribute('aria-label', 'Fermer le menu');

            if (isStaffSidebar) {
                document.body.classList.add('menu-open');
            }
        }

        function closeMenu() {
            target.classList.remove('ouvert');
            button.setAttribute('aria-expanded', 'false');
            button.setAttribute('aria-label', 'Ouvrir le menu');
            document.body.classList.remove('menu-open');
        }

        button.addEventListener('click', function () {
            if (target.classList.contains('ouvert')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (!target.classList.contains('ouvert')) {
                return;
            }

            if (target.contains(event.target) || button.contains(event.target)) {
                return;
            }

            closeMenu();
        });

        target.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
    });
})();
