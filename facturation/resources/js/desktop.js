require('./bootstrap');

window.Vue = require('vue').default;

const DesktopApp = require('./components/DesktopApp.vue').default;

document.addEventListener('DOMContentLoaded', () => {
    const element = document.getElementById('desktop-app');
    if (!element) {
        return;
    }

    const config = JSON.parse(element.dataset.config || '{}');

    new Vue({
        el: '#desktop-app',
        components: { DesktopApp },
        data: () => ({ config }),
        template: '<DesktopApp :config="config" />',
    });
});
