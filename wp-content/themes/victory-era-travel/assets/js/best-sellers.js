document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-best-seller-tabs]').forEach(function (tablist) {
        var tabs = Array.prototype.slice.call(tablist.querySelectorAll('[role="tab"]'));

        function activateTab(tab, moveFocus) {
            tabs.forEach(function (item) {
                var selected = item === tab;
                var panel = document.getElementById(item.getAttribute('aria-controls'));

                item.setAttribute('aria-selected', selected ? 'true' : 'false');
                item.setAttribute('tabindex', selected ? '0' : '-1');
                if (panel) {
                    panel.hidden = !selected;
                }
            });

            if (moveFocus) {
                tab.focus();
            }
        }

        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () {
                activateTab(tab, false);
            });

            tab.addEventListener('keydown', function (event) {
                var nextIndex = index;
                if (event.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                } else {
                    return;
                }

                event.preventDefault();
                activateTab(tabs[nextIndex], true);
            });
        });
    });
});
