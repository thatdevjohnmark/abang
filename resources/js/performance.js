// Performance monitoring and optimization utilities for ABANG Transportation
class PerformanceMonitor {
    constructor() {
        this.metrics = {
            pageLoad: 0,
            apiCalls: 0,
            apiResponseTime: 0,
            cacheHits: 0,
            cacheMisses: 0,
            websocketMessages: 0,
            errors: 0
        };
        this.startTime = performance.now();
        this.observers = new Map();
    }

    /**
     * Initialize performance monitoring
     */
    init() {
        this.measurePageLoad();
        this.setupApiMonitoring();
        this.setupWebSocketMonitoring();
        this.setupErrorMonitoring();
        this.setupResourceMonitoring();
    }

    /**
     * Measure page load time
     */
    measurePageLoad() {
        window.addEventListener('load', () => {
            setTimeout(() => {
                const perfData = performance.timing;
                this.metrics.pageLoad = perfData.loadEventEnd - perfData.navigationStart;
                console.log(`Page load time: ${this.metrics.pageLoad}ms`);
                this.emit('pageLoad', this.metrics.pageLoad);
            }, 0);
        });
    }

    /**
     * Setup API call monitoring
     */
    setupApiMonitoring() {
        const originalFetch = window.fetch;
        const self = this;

        window.fetch = function(...args) {
            const startTime = performance.now();
            self.metrics.apiCalls++;

            return originalFetch.apply(this, args)
                .then(response => {
                    const endTime = performance.now();
                    const responseTime = endTime - startTime;
                    self.metrics.apiResponseTime = (self.metrics.apiResponseTime + responseTime) / 2;
                    
                    console.log(`API call to ${args[0]} took ${responseTime.toFixed(2)}ms`);
                    self.emit('apiCall', { url: args[0], responseTime, status: response.status });
                    
                    return response;
                })
                .catch(error => {
                    const endTime = performance.now();
                    const responseTime = endTime - startTime;
                    self.metrics.errors++;
                    
                    console.error(`API call to ${args[0]} failed after ${responseTime.toFixed(2)}ms:`, error);
                    self.emit('apiError', { url: args[0], responseTime, error });
                    
                    throw error;
                });
        };
    }

    /**
     * Setup WebSocket monitoring
     */
    setupWebSocketMonitoring() {
        if (window.abangWebSocket) {
            window.abangWebSocket.addListener('connected', () => {
                console.log('WebSocket connected - performance monitoring active');
            });

            window.abangWebSocket.addListener('driver-locations', () => {
                this.metrics.websocketMessages++;
                this.emit('websocketMessage', 'driver-locations');
            });

            window.abangWebSocket.addListener('reservations', () => {
                this.metrics.websocketMessages++;
                this.emit('websocketMessage', 'reservations');
            });
        }
    }

    /**
     * Setup error monitoring
     */
    setupErrorMonitoring() {
        window.addEventListener('error', (event) => {
            this.metrics.errors++;
            console.error('JavaScript error:', event.error);
            this.emit('error', event.error);
        });

        window.addEventListener('unhandledrejection', (event) => {
            this.metrics.errors++;
            console.error('Unhandled promise rejection:', event.reason);
            this.emit('error', event.reason);
        });
    }

    /**
     * Setup resource monitoring
     */
    setupResourceMonitoring() {
        if ('PerformanceObserver' in window) {
            // Monitor long tasks
            const longTaskObserver = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    if (entry.duration > 50) {
                        console.warn(`Long task detected: ${entry.duration.toFixed(2)}ms`);
                        this.emit('longTask', entry);
                    }
                }
            });
            longTaskObserver.observe({ entryTypes: ['longtask'] });

            // Monitor navigation timing
            const navigationObserver = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    console.log('Navigation timing:', entry);
                    this.emit('navigation', entry);
                }
            });
            navigationObserver.observe({ entryTypes: ['navigation'] });

            this.observers.set('longTask', longTaskObserver);
            this.observers.set('navigation', navigationObserver);
        }
    }

    /**
     * Measure function execution time
     */
    measureFunction(fn, name) {
        return (...args) => {
            const startTime = performance.now();
            const result = fn.apply(this, args);
            const endTime = performance.now();
            const executionTime = endTime - startTime;
            
            console.log(`Function ${name} executed in ${executionTime.toFixed(2)}ms`);
            this.emit('functionExecution', { name, executionTime });
            
            return result;
        };
    }

    /**
     * Measure async function execution time
     */
    measureAsyncFunction(fn, name) {
        return async (...args) => {
            const startTime = performance.now();
            try {
                const result = await fn.apply(this, args);
                const endTime = performance.now();
                const executionTime = endTime - startTime;
                
                console.log(`Async function ${name} executed in ${executionTime.toFixed(2)}ms`);
                this.emit('asyncFunctionExecution', { name, executionTime });
                
                return result;
            } catch (error) {
                const endTime = performance.now();
                const executionTime = endTime - startTime;
                
                console.error(`Async function ${name} failed after ${executionTime.toFixed(2)}ms:`, error);
                this.emit('asyncFunctionError', { name, executionTime, error });
                
                throw error;
            }
        };
    }

    /**
     * Get performance metrics
     */
    getMetrics() {
        const currentTime = performance.now();
        const totalTime = currentTime - this.startTime;
        
        return {
            ...this.metrics,
            totalTime: totalTime,
            uptime: totalTime,
            memoryUsage: this.getMemoryUsage(),
            connectionStatus: window.abangWebSocket ? window.abangWebSocket.getConnectionStatus() : null
        };
    }

    /**
     * Get memory usage (if available)
     */
    getMemoryUsage() {
        if ('memory' in performance) {
            return {
                used: Math.round(performance.memory.usedJSHeapSize / 1024 / 1024),
                total: Math.round(performance.memory.totalJSHeapSize / 1024 / 1024),
                limit: Math.round(performance.memory.jsHeapSizeLimit / 1024 / 1024)
            };
        }
        return null;
    }

    /**
     * Generate performance report
     */
    generateReport() {
        const metrics = this.getMetrics();
        const report = {
            timestamp: new Date().toISOString(),
            metrics: metrics,
            recommendations: this.getRecommendations(metrics)
        };
        
        console.log('Performance Report:', report);
        return report;
    }

    /**
     * Get performance recommendations
     */
    getRecommendations(metrics) {
        const recommendations = [];
        
        if (metrics.pageLoad > 3000) {
            recommendations.push('Page load time is slow. Consider optimizing images and reducing bundle size.');
        }
        
        if (metrics.apiResponseTime > 1000) {
            recommendations.push('API response time is slow. Consider implementing caching or optimizing queries.');
        }
        
        if (metrics.errors > 0) {
            recommendations.push('Errors detected. Check console for details and fix issues.');
        }
        
        if (metrics.websocketMessages === 0) {
            recommendations.push('No WebSocket messages received. Check connection status.');
        }
        
        return recommendations;
    }

    /**
     * Add event listener
     */
    addEventListener(event, callback) {
        if (!this.observers.has(event)) {
            this.observers.set(event, []);
        }
        this.observers.get(event).push(callback);
    }

    /**
     * Remove event listener
     */
    removeEventListener(event, callback) {
        if (this.observers.has(event)) {
            const callbacks = this.observers.get(event);
            const index = callbacks.indexOf(callback);
            if (index > -1) {
                callbacks.splice(index, 1);
            }
        }
    }

    /**
     * Emit event
     */
    emit(event, data) {
        if (this.observers.has(event)) {
            this.observers.get(event).forEach(callback => {
                try {
                    callback(data);
                } catch (error) {
                    console.error('Error in performance monitor listener:', error);
                }
            });
        }
    }

    /**
     * Cleanup observers
     */
    cleanup() {
        this.observers.forEach(observer => {
            if (observer.disconnect) {
                observer.disconnect();
            }
        });
        this.observers.clear();
    }
}

// Create global instance
window.performanceMonitor = new PerformanceMonitor();

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.performanceMonitor.init();
});

// Export for module usage
export default PerformanceMonitor;
