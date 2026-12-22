(function () {
    'use strict';

    var toggle = document.querySelector('.menu-toggle');
    var navigation = document.querySelector('.primary-navigation');

    if (toggle && navigation) {
        toggle.addEventListener('click', function () {
            var isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            navigation.classList.toggle('is-open');
        });
    }
})();
