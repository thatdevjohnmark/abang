(function() {
    'use strict';
    
    // Loading Modal Manager
    class LoadingModal {
        constructor() {
            this.modal = null;
            this.isVisible = false;
            this.activeButtons = new Set();
            this.init();
        }
        
        init() {
            // Initialize the loading modal
            const modalElement = document.getElementById('abangLoadingModal');
            if (modalElement) {
                this.modal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false,
                    focus: false
                });
            }
            
            // Set up global button click handlers
            this.setupButtonHandlers();
            
            // Set up form submission handlers
            this.setupFormHandlers();
            
            // Set up AJAX request handlers
            this.setupAjaxHandlers();
        }
        
        setupButtonHandlers() {
            document.addEventListener('click', (e) => {
                const button = e.target.closest('button, .btn, [role="button"]');
                if (!button) return;
                
                // Skip if button is already loading or has no-loading attribute
                if (button.classList.contains('btn-loading') || 
                    button.hasAttribute('data-no-loading') ||
                    button.disabled) {
                    return;
                }
                
                // Skip close buttons and modal triggers
                if (button.classList.contains('btn-close') || 
                    button.hasAttribute('data-bs-dismiss') ||
                    button.hasAttribute('data-bs-toggle')) {
                    return;
                }
                
                // Check if button should trigger loading
                if (this.shouldShowLoading(button)) {
                    this.showButtonLoading(button);
                }
            });
        }
        
        setupFormHandlers() {
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!form) return;
                
                // Skip if form has no-loading attribute
                if (form.hasAttribute('data-no-loading')) {
                    return;
                }
                
                // Check if form should trigger loading
                if (this.shouldShowFormLoading(form)) {
                    this.showFormLoading(form);
                }
            });
        }
        
        setupAjaxHandlers() {
            // Override fetch to show loading for AJAX requests
            const originalFetch = window.fetch;
            window.fetch = async (...args) => {
                const url = args[0];
                const options = args[1] || {};
                
                // Skip loading for certain requests
                if (this.shouldSkipAjaxLoading(url, options)) {
                    return originalFetch(...args);
                }
                
                this.showAjaxLoading();
                
                try {
                    const response = await originalFetch(...args);
                    this.hideAjaxLoading();
                    return response;
                } catch (error) {
                    this.hideAjaxLoading();
                    throw error;
                }
            };
        }
        
        shouldShowLoading(button) {
            // Show loading for buttons that likely trigger actions
            const actionTypes = [
                'submit', 'save', 'create', 'update', 'delete', 'edit',
                'add', 'remove', 'send', 'process', 'generate', 'export',
                'import', 'upload', 'download', 'confirm', 'approve', 'reject'
            ];
            
            const buttonText = button.textContent.toLowerCase().trim();
            const buttonClass = button.className.toLowerCase();
            
            // Check if button text contains action words
            const hasActionText = actionTypes.some(action => 
                buttonText.includes(action) || buttonClass.includes(action)
            );
            
            // Check if button has specific attributes
            const hasActionAttr = button.hasAttribute('data-action') ||
                                 button.hasAttribute('data-submit') ||
                                 button.type === 'submit';
            
            return hasActionText || hasActionAttr;
        }
        
        shouldShowFormLoading(form) {
            // Show loading for forms that likely submit data
            const method = (form.method || 'GET').toUpperCase();
            return method === 'POST' || method === 'PUT' || method === 'PATCH' || method === 'DELETE';
        }
        
        shouldSkipAjaxLoading(url, options) {
            // Skip loading for certain types of requests
            const skipPatterns = [
                /\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot)$/i,
                /\/api\/health/,
                /\/api\/status/
            ];
            
            return skipPatterns.some(pattern => pattern.test(url));
        }
        
        showButtonLoading(button) {
            if (this.activeButtons.has(button)) return;
            
            this.activeButtons.add(button);
            
            // Store original content
            button.dataset.originalContent = button.innerHTML;
            button.dataset.originalDisabled = button.disabled;
            
            // Add loading state
            button.classList.add('btn-loading');
            button.disabled = true;
            
            // Wrap text content
            const textContent = button.textContent.trim();
            if (textContent) {
                button.innerHTML = `<span class="btn-text">${textContent}</span>`;
            }
            
            // Auto-hide after timeout (fallback)
            setTimeout(() => {
                this.hideButtonLoading(button);
            }, 30000); // 30 seconds timeout
        }
        
        hideButtonLoading(button) {
            if (!this.activeButtons.has(button)) return;
            
            this.activeButtons.delete(button);
            
            // Restore original state
            button.classList.remove('btn-loading');
            button.disabled = button.dataset.originalDisabled === 'true';
            button.innerHTML = button.dataset.originalContent || button.innerHTML;
            
            // Clean up data attributes
            delete button.dataset.originalContent;
            delete button.dataset.originalDisabled;
        }
        
        showFormLoading(form) {
            if (form.dataset.loadingShown) return;
            
            form.dataset.loadingShown = 'true';
            
            // Create loading overlay
            const overlay = document.createElement('div');
            overlay.className = 'form-loading-overlay';
            overlay.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
            
            // Make form container relative
            const formContainer = form.closest('.card, .modal-body, .container, .row') || form.parentElement;
            if (formContainer) {
                formContainer.style.position = 'relative';
                formContainer.appendChild(overlay);
            }
            
            // Auto-hide after timeout (fallback)
            setTimeout(() => {
                this.hideFormLoading(form);
            }, 30000); // 30 seconds timeout
        }
        
        hideFormLoading(form) {
            if (!form.dataset.loadingShown) return;
            
            form.dataset.loadingShown = '';
            
            // Remove loading overlay
            const overlay = form.parentElement?.querySelector('.form-loading-overlay');
            if (overlay) {
                overlay.remove();
            }
        }
        
        showAjaxLoading() {
            if (this.isVisible) return;
            
            this.isVisible = true;
            if (this.modal) {
                this.modal.show();
            }
        }
        
        hideAjaxLoading() {
            if (!this.isVisible) return;
            
            this.isVisible = false;
            if (this.modal) {
                this.modal.hide();
            }
        }
        
        show(message = 'Processing...', title = 'Please wait') {
            this.updateContent(title, message);
            this.showAjaxLoading();
        }
        
        hide() {
            this.hideAjaxLoading();
        }
        
        updateContent(title, message) {
            const titleElement = document.querySelector('#abangLoadingModal .loading-title');
            const messageElement = document.querySelector('#abangLoadingModal .loading-message');
            
            if (titleElement) titleElement.textContent = title;
            if (messageElement) messageElement.textContent = message;
        }
    }
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        window.ABANGLoadingModal = new LoadingModal();
        
        // Global functions for manual control
        window.showLoading = function(title, message) {
            window.ABANGLoadingModal.show(message, title);
        };
        
        window.hideLoading = function() {
            window.ABANGLoadingModal.hide();
        };
        
        console.log('🚀 ABANG Loading Modal initialized');
    });
    
})();
