const CONFIG = {
    BASE_URL: window.location.hostname.includes('localhost') || window.location.hostname === '127.0.0.1'
        ? 'http://127.0.0.1:8000' // using artisan serve port by default, adapt if you use WAMP/XAMPP
        : 'https://www.recordwise.gethealthdiary.com'
};

// Also configure where the API specifically is, if different
CONFIG.API_URL = window.location.hostname.includes('localhost') || window.location.hostname === '127.0.0.1'
    ? 'http://127.0.0.1:8000'
    : 'https://www.recordwise.gethealthdiary.com/api';
