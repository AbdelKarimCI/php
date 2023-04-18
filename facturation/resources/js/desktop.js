import './bootstrap';
import Vue from 'vue';
import DesktopApp from './components/DesktopApp.vue';

window.Vue = Vue;

const mountDesktopApp = () => {
    const element = document.getElementById('desktop-app');
    if (!element) {
        return;
    }

    if (element.__vue__) {
        return;
    }

    const config = JSON.parse(element.dataset.config ?? '{}');

    new Vue({
        el: '#desktop-app',
        components: { DesktopApp },
        data: () => ({ config }),
        template: '<DesktopApp :config="config" />',
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountDesktopApp);
} else {
    mountDesktopApp();
}
