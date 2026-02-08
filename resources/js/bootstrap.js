import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add token to every request if it exists
const token = localStorage.getItem('authToken');
if (token) {
    window.axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Intercept responses to handle 401 errors
window.axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            localStorage.removeItem('authToken');
            localStorage.removeItem('user');
            // dispatch an event so the app can handle unauthorized state without full reload
            try {
                window.dispatchEvent(new CustomEvent('auth:unauthorized'))
            } catch (e) {
                // ignore
            }
        }
        return Promise.reject(error);
    }
);
