// WebSocket connection management for ABANG Transportation
class AbangWebSocketManager {
    constructor() {
        this.echo = null;
        this.isConnected = false;
        this.reconnectAttempts = 0;
        this.maxReconnectAttempts = 5;
        this.reconnectDelay = 1000;
        this.listeners = new Map();
    }

    /**
     * Initialize WebSocket connection
     */
    init() {
        if (this.echo) {
            return this.echo;
        }

        this.echo = window.Echo;
        this.setupConnectionHandlers();
        return this.echo;
    }

    /**
     * Setup connection event handlers
     */
    setupConnectionHandlers() {
        if (!this.echo) return;

        // Connection established
        this.echo.connector.pusher.connection.bind('connected', () => {
            console.log('WebSocket connected');
            this.isConnected = true;
            this.reconnectAttempts = 0;
            this.emit('connected');
        });

        // Connection lost
        this.echo.connector.pusher.connection.bind('disconnected', () => {
            console.log('WebSocket disconnected');
            this.isConnected = false;
            this.emit('disconnected');
        });

        // Connection error
        this.echo.connector.pusher.connection.bind('error', (error) => {
            console.error('WebSocket error:', error);
            this.emit('error', error);
        });

        // Reconnection attempt
        this.echo.connector.pusher.connection.bind('reconnecting', () => {
            console.log('WebSocket reconnecting...');
            this.reconnectAttempts++;
            this.emit('reconnecting', this.reconnectAttempts);
        });
    }

    /**
     * Listen to driver location updates
     */
    listenToDriverLocations(callback) {
        if (!this.echo) return;

        this.echo.channel('driver-locations')
            .listen('DriverLocationUpdated', (data) => {
                console.log('Driver location update received:', data);
                callback(data);
            });

        this.addListener('driver-locations', callback);
    }

    /**
     * Listen to reservation updates
     */
    listenToReservations(callback) {
        if (!this.echo) return;

        this.echo.private('admin.reservations')
            .listen('ReservationStatusChanged', (data) => {
                console.log('Reservation update received:', data);
                callback(data);
            });

        this.addListener('reservations', callback);
    }

    /**
     * Listen to user-specific updates
     */
    listenToUserUpdates(userId, callback) {
        if (!this.echo) return;

        this.echo.private(`user.${userId}`)
            .listen('ReservationStatusChanged', (data) => {
                console.log('User update received:', data);
                callback(data);
            });

        this.addListener(`user.${userId}`, callback);
    }

    /**
     * Listen to operator-specific updates
     */
    listenToOperatorUpdates(operatorId, callback) {
        if (!this.echo) return;

        this.echo.private(`operator.${operatorId}.drivers`)
            .listen('DriverLocationUpdated', (data) => {
                console.log('Operator driver update received:', data);
                callback(data);
            });

        this.addListener(`operator.${operatorId}`, callback);
    }

    /**
     * Add event listener
     */
    addListener(event, callback) {
        if (!this.listeners.has(event)) {
            this.listeners.set(event, []);
        }
        this.listeners.get(event).push(callback);
    }

    /**
     * Remove event listener
     */
    removeListener(event, callback) {
        if (this.listeners.has(event)) {
            const callbacks = this.listeners.get(event);
            const index = callbacks.indexOf(callback);
            if (index > -1) {
                callbacks.splice(index, 1);
            }
        }
    }

    /**
     * Emit event to listeners
     */
    emit(event, data) {
        if (this.listeners.has(event)) {
            this.listeners.get(event).forEach(callback => {
                try {
                    callback(data);
                } catch (error) {
                    console.error('Error in WebSocket listener:', error);
                }
            });
        }
    }

    /**
     * Disconnect WebSocket
     */
    disconnect() {
        if (this.echo) {
            this.echo.disconnect();
            this.echo = null;
            this.isConnected = false;
            this.listeners.clear();
        }
    }

    /**
     * Get connection status
     */
    getConnectionStatus() {
        return {
            isConnected: this.isConnected,
            reconnectAttempts: this.reconnectAttempts,
            maxReconnectAttempts: this.maxReconnectAttempts
        };
    }

    /**
     * Send message to server (if needed)
     */
    sendMessage(channel, event, data) {
        if (!this.echo || !this.isConnected) {
            console.error('WebSocket not connected');
            return false;
        }

        try {
            this.echo.private(channel).whisper(event, data);
            return true;
        } catch (error) {
            console.error('Error sending WebSocket message:', error);
            return false;
        }
    }
}

// Create global instance
window.abangWebSocket = new AbangWebSocketManager();

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.abangWebSocket.init();
});

// Export for module usage
export default AbangWebSocketManager;
