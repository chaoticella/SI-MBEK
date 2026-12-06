import './bootstrap';

import $ from 'jquery';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

import './kesehatan';

window.$ = window.jQuery = $;
window.Alpine = Alpine;
window.Chart = Chart;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Alpine.start());
} else {
    Alpine.start();
}
