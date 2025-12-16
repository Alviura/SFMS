import './bootstrap';

// 1. Import jQuery and make it globally available (optional, but often needed)
import $ from 'jquery';
window.jQuery = window.$ = $;

// 2. Import Select2 (this is the key step)
import 'select2'; 
import 'select2/dist/css/select2.css'; // Also import the CSS
// Note: You may need to import your specific Select2 theme CSS as well.

// Now your custom code can run:
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4', // or whatever theme you are using
        width: '100%'
    });
    // ... your Farm/House AJAX logic ...
});