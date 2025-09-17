import './bootstrap';
import { createApp } from 'vue';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Configure Laravel Echo for real-time features
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    wsHost: import.meta.env.VITE_PUSHER_HOST,
    wsPort: import.meta.env.VITE_PUSHER_PORT,
    wssPort: import.meta.env.VITE_PUSHER_PORT,
    forceTLS: false,
    enabledTransports: ['ws', 'wss'],
});

// Real-time driver location updates
window.Echo.channel('driver-locations')
    .listen('DriverLocationUpdated', (e) => {
        console.log('Driver location updated:', e);
        // Update driver location on map
        if (window.updateDriverLocation) {
            window.updateDriverLocation(e);
        }
    });

// Real-time reservation updates
window.Echo.private('admin.reservations')
    .listen('ReservationStatusChanged', (e) => {
        console.log('Reservation status changed:', e);
        // Update reservation status in UI
        if (window.updateReservationStatus) {
            window.updateReservationStatus(e);
        }
    });

// Real-time notifications
window.Echo.private('user.' + window.userId)
    .listen('ReservationStatusChanged', (e) => {
        console.log('User reservation update:', e);
        // Show notification to user
        if (window.showNotification) {
            window.showNotification(e);
        }
    });

// Initialize Vue app if needed
const app = createApp({});

// Global error handler
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
});

// Performance monitoring
if (window.performance) {
    window.addEventListener('load', function() {
        setTimeout(function() {
            const perfData = window.performance.timing;
            const loadTime = perfData.loadEventEnd - perfData.navigationStart;
            console.log('Page load time:', loadTime + 'ms');
        }, 0);
    });
}