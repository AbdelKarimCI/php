require('./bootstrap');

window.Vue = require('vue').default;

Vue.component('facture-form', require('./components/FactureForm.vue').default);

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('app')) {
        new Vue({
            el: '#app',
        });
    }
});
