import _ from 'lodash';
import $ from 'jquery';
import 'bootstrap';
import axios from 'axios';

// Assign to window for global access
window._ = _;
window.$ = window.jQuery = $;

// Axios setup
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

window.axios = axios;