import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const initProductTabsShowcase = () => {
    document.querySelectorAll('[data-product-tabs-showcase]').forEach((showcase) => {
        const tabs = Array.from(showcase.querySelectorAll('[data-showcase-tab]'));
        const panels = Array.from(showcase.querySelectorAll('[data-showcase-panel]'));

        if (! tabs.length || ! panels.length || showcase.dataset.tabsReady === 'true') {
            return;
        }

        const activateTab = (tab) => {
            const targetId = tab.dataset.target;

            tabs.forEach((item) => {
                const isActive = item === tab;

                item.classList.toggle('is-active', isActive);
                item.classList.toggle('text-slate-950', isActive);
                item.classList.toggle('text-slate-400', ! isActive);
                item.setAttribute('aria-selected', isActive ? 'true' : 'false');

                const line = item.querySelector('[data-showcase-tab-line]');

                if (line) {
                    line.classList.toggle('opacity-100', isActive);
                    line.classList.toggle('opacity-0', ! isActive);
                }
            });

            panels.forEach((panel) => {
                const isActive = panel.id === targetId;

                panel.classList.toggle('hidden', ! isActive);
                panel.classList.toggle('block', isActive);
                panel.classList.toggle('opacity-0', ! isActive);
                panel.classList.toggle('opacity-100', isActive);
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => activateTab(tab));
        });

        activateTab(tabs[0]);
        showcase.dataset.tabsReady = 'true';
    });
};

document.addEventListener('DOMContentLoaded', initProductTabsShowcase);

const initDualProductShowcase = () => {
    document.querySelectorAll('[data-dual-product-showcase]').forEach((showcase) => {
        const sections = Array.from(showcase.querySelectorAll('[data-dual-section]'));

        if (! sections.length || showcase.dataset.dualReady === 'true') {
            return;
        }

        sections.forEach((section) => {
            const tabs = Array.from(section.querySelectorAll('[data-dual-tab]'));
            const panels = Array.from(section.querySelectorAll('[data-dual-panel]'));

            if (! tabs.length || ! panels.length) {
                return;
            }

            const activateTab = (tab) => {
                const targetId = tab.dataset.target;

                tabs.forEach((item) => {
                    const isActive = item === tab;

                    item.classList.toggle('is-active', isActive);
                    item.classList.toggle('text-slate-950', isActive);
                    item.classList.toggle('text-slate-400', ! isActive);
                    item.setAttribute('aria-selected', isActive ? 'true' : 'false');

                    const line = item.querySelector('[data-dual-tab-line]');

                    if (line) {
                        line.classList.toggle('opacity-100', isActive);
                        line.classList.toggle('opacity-0', ! isActive);
                    }
                });

                panels.forEach((panel) => {
                    const isActive = panel.id === targetId;

                    panel.classList.toggle('hidden', ! isActive);
                    panel.classList.toggle('block', isActive);
                    panel.classList.toggle('opacity-0', ! isActive);
                    panel.classList.toggle('opacity-100', isActive);
                });
            };

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => activateTab(tab));
            });

            activateTab(tabs[0]);
        });

        showcase.dataset.dualReady = 'true';
    });
};

document.addEventListener('DOMContentLoaded', initDualProductShowcase);
