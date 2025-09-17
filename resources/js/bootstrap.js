import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add CSRF token to all requests
const token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Add authentication token if available
const authToken = localStorage.getItem('auth_token');
if (authToken) {
    window.axios.defaults.headers.common['Authorization'] = `Bearer ${authToken}`;
}

// Request interceptor for loading states
window.axios.interceptors.request.use(
    function (config) {
        // Show loading indicator
        if (window.showLoading) {
            window.showLoading();
        }
        return config;
    },
    function (error) {
        return Promise.reject(error);
    }
);

// Response interceptor for error handling
window.axios.interceptors.response.use(
    function (response) {
        // Hide loading indicator
        if (window.hideLoading) {
            window.hideLoading();
        }
        return response;
    },
    function (error) {
        // Hide loading indicator
        if (window.hideLoading) {
            window.hideLoading();
        }

        // Handle authentication errors
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('auth_token');
            window.location.href = '/login';
        }

        // Handle server errors
        if (error.response && error.response.status >= 500) {
            console.error('Server error:', error.response.data);
            if (window.showError) {
                window.showError('Server error occurred. Please try again.');
            }
        }

        return Promise.reject(error);
    }
);