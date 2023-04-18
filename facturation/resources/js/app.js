import './bootstrap';
import Vue from 'vue';
import FactureForm from './components/FactureForm.vue';

window.Vue = Vue;

Vue.component('facture-form', FactureForm);

const boot = () => {
    const app = document.getElementById('app');
    if (!app) {
        return;
    }

    if (app.__vue__) {
        return;
    }

    new Vue({
        el: '#app',
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
