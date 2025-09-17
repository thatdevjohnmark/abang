(function () {
    const modalEl = document.getElementById('abangGlobalModal');
    if (!modalEl) {
        console.error('abangGlobalModal element not found');
        return;
    }
    
    const modal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: true });
    const modalDialog = modalEl.querySelector('.modal-dialog');
    const modalBody = modalEl.querySelector('.modern-modal-body');
    const modalTitleText = modalEl.querySelector('.modal-title-text');
    const modalSubtitleText = modalEl.querySelector('.modal-subtitle-text');
    const modalIcon = modalEl.querySelector('.modal-icon');
    const modalFooter = modalEl.querySelector('.modal-footer');
    const modalFooterInfo = modalEl.querySelector('.modal-footer-info');
    const modalPrimaryBtn = modalEl.querySelector('#modalPrimaryAction');
    
    // Debug logging with null checks
    if (modalEl) {
        console.log('Modal elements found:', {
            modalEl: !!modalEl,
            modalDialog: !!modalDialog,
            modalBody: !!modalBody,
            modalTitleText: !!modalTitleText,
            modalSubtitleText: !!modalSubtitleText,
            modalIcon: !!modalIcon,
            modalFooter: !!modalFooter,
            modalFooterInfo: !!modalFooterInfo
        });
    } else {
        console.warn('Modal element not found - skipping initialization');
        return;
    }
    
    let currentRequest = null;

    // Modal size management
    const modalSizes = {
        sm: 'modal-sm',
        md: '',
        lg: 'modal-lg',
        xl: 'modal-xl'
    };

    function setModalSize(size) {
        Object.values(modalSizes).forEach(cls => cls && modalDialog.classList.remove(cls));
        if (modalSizes[size]) modalDialog.classList.add(modalSizes[size]);
        modalDialog.dataset.size = size;
    }

    // Enhanced link detection
    function isInternalLink(anchor) {
        try { 
            const url = new URL(anchor.href); 
            return location.host === url.host; 
        } catch { 
            return false; 
        }
    }

    function wantsModal(anchor) {
        if (!anchor) return false;
        if (anchor.dataset.noModal === 'true') return false;
        if (anchor.target === '_blank') return false;
        if (!isInternalLink(anchor)) return false;
        
        const href = anchor.getAttribute('href') || '';
        
        // Explicit modal request
        if (anchor.dataset.modal === 'true') return true;
        
        // Auto-detect patterns (more comprehensive)
        const autoModalPatterns = [
            /\/(create|edit|show|view|details)(\/|$|\?)/i,
            /\/modal\//i,
            /\?.*modal/i
        ];
        
        return autoModalPatterns.some(pattern => pattern.test(href));
    }

    function appendModalQuery(url) {
        if (!url) return url;
        const separator = url.includes('?') ? '&' : '?';
        return url + separator + 'modal=1';
    }

    function showLoading(message = 'Loading...') {
        modalBody.innerHTML = `
            <div class="loading-state">
                <div class="spinner"></div>
                <span>${message}</span>
            </div>`;
        modalBody.classList.remove('has-content');
        modalFooter.classList.add('d-none');
        if (modalFooterInfo) {
            modalFooterInfo.textContent = '';
        }
    }

    function showError(message, details = null) {
        modalBody.innerHTML = `
            <div class="error-state text-center">
                <div class="error-icon mb-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h6 class="mb-2">${message}</h6>
                ${details ? `<p class="text-muted small mb-3">${details}</p>` : ''}
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Close
                </button>
            </div>`;
        modalBody.classList.add('has-content');
    }

    function updateModalMeta(anchor) {
        // Update title
        const title = anchor.getAttribute('data-title') || 
                     anchor.getAttribute('title') || 
                     anchor.textContent.trim() || 
                     'ABANG';
        if (modalTitleText) {
            modalTitleText.textContent = title;
        }

        // Update subtitle
        const subtitle = anchor.getAttribute('data-subtitle') || 
                        anchor.getAttribute('data-description') || 
                        'Transport Management System';
        if (modalSubtitleText) {
            modalSubtitleText.textContent = subtitle;
        }

        // Update icon with proper styling
        const icon = anchor.getAttribute('data-icon') || 'fa-cube';
        if (modalIcon) {
            modalIcon.className = `modal-icon fas ${icon} me-2 text-white`;
        }

        // Update size
        const size = anchor.getAttribute('data-size') || 'xl';
        setModalSize(size);

        // Update footer info
        const info = anchor.getAttribute('data-info') || '';
        if (modalFooterInfo) {
            modalFooterInfo.textContent = info;
        }
    }

    function setConfirmLabelByForm(form) {
        if (!modalPrimaryBtn) return;
        // Detect method: treat GET/POST without _method PUT/PATCH as Create, otherwise Update
        const methodInput = form.querySelector('input[name="_method"]');
        const verb = (methodInput ? methodInput.value : form.method || 'POST').toUpperCase();
        const isUpdate = verb === 'PUT' || verb === 'PATCH';
        const custom = form.dataset.confirmLabel;
        modalPrimaryBtn.textContent = custom || (isUpdate ? 'Update' : 'Create');
    }

    function wireConfirmToForm(form) {
        if (!modalPrimaryBtn) return;
        setConfirmLabelByForm(form);
        // Avoid multiple listeners
        modalPrimaryBtn.onclick = () => {
            // Prefer triggering the form submit event to reuse AJAX handler
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        };
    }

    // Enhanced click handler
    document.addEventListener('click', async (e) => {
        const anchor = e.target.closest('a');
        if (!anchor) return;
        
        // Debug logging
        console.log('Modal system: Click detected on anchor:', {
            href: anchor.href,
            wantsModal: wantsModal(anchor),
            hasDataModal: anchor.dataset.modal,
            patterns: /\/(create|edit|show|view|details)(\/|$|\?)/i.test(anchor.href)
        });
        
        if (!wantsModal(anchor)) return;
        
        e.preventDefault();
        
        // Cancel any pending request
        if (currentRequest) {
            currentRequest.abort();
            currentRequest = null;
        }

        updateModalMeta(anchor);
        showLoading();
        modal.show();

        try {
            const controller = new AbortController();
            currentRequest = controller;
            
            const res = await fetch(appendModalQuery(anchor.href), { 
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html,application/json'
                },
                signal: controller.signal
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}: ${res.statusText}`);
            }

            const contentType = res.headers.get('content-type') || '';
            
            if (contentType.includes('application/json')) {
                const data = await res.json();
                if (data.html) {
                    modalBody.innerHTML = data.html;
                } else if (data.message) {
                    showError('Information', data.message);
                }
            } else {
                const html = await res.text();
                modalBody.innerHTML = html;
            }
            
            modalBody.classList.add('has-content');
            modalFooter.classList.remove('d-none');
            enhanceModalContent();
            
        } catch (err) {
            if (err.name === 'AbortError') return; // Request was cancelled
            console.error('Modal load error:', err);
            showError('Failed to load content', err.message);
        } finally {
            currentRequest = null;
        }
    });

    // Enhanced content enhancement
    function enhanceModalContent() {
        // Enhance forms
        modalBody.querySelectorAll('form').forEach(form => {
            if (form.dataset.enhanced === 'true') return; // Already enhanced
            form.dataset.enhanced = 'true';

            // Wire confirm button to this form
            wireConfirmToForm(form);

            form.addEventListener('submit', async (e) => {
                if (form.dataset.noAjax === 'true') return; // Allow normal submit
                
                e.preventDefault();
                
                const submitBtn = form.querySelector('[type="submit"]');
                const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';
                const loadingText = form.dataset.loadingText || 'Saving...';
                
                if (submitBtn) { 
                    submitBtn.disabled = true; 
                    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-1"></i>${loadingText}`;
                }
                
                try {
                    const formData = new FormData(form);
                    const method = form.method?.toUpperCase() || 'POST';
                    
                    const res = await fetch(form.action, {
                        method: method,
                        body: formData,
                        headers: { 
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html,application/json'
                        }
                    });
                    
                    const contentType = res.headers.get('content-type') || '';
                    
                    if (contentType.includes('application/json')) {
                        const data = await res.json();
                        if (res.ok) {
                            // Success with JSON response
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else if (data.reload !== false) {
                                modal.hide();
                                window.location.reload();
                            } else if (data.html) {
                                modalBody.innerHTML = data.html;
                                enhanceModalContent();
                                
                                // Show dialog if specified
                                if (data.showDialog && window.DynamicDialog) {
                                    window.DynamicDialog.show(data.showDialog);
                                }
                            }
                        } else {
                            // Validation errors in JSON
                            if (data.errors) {
                                displayValidationErrors(form, data.errors);
                            } else {
                                showError('Validation Error', data.message || 'Please check your input.');
                            }
                        }
                    } else if (contentType.includes('text/html')) {
                        // HTML response (validation errors or success page)
                        modalBody.innerHTML = await res.text();
                        enhanceModalContent();
                    } else {
                        // Other response types
                        if (res.ok) {
                            modal.hide();
                            window.location.reload();
                        } else {
                            const text = await res.text();
                            showError('Request Failed', text || `HTTP ${res.status}`);
                        }
                    }
                    
                } catch (err) {
                    console.error('Form submission error:', err);
                    showError('Network Error', 'Please check your connection and try again.');
                } finally {
                    if (submitBtn) { 
                        submitBtn.disabled = false; 
                        submitBtn.innerHTML = originalBtnContent; 
                    }
                }
            });
        });

        // If there is exactly one form, ensure label is set
        const firstForm = modalBody.querySelector('form');
        if (firstForm) {
            setConfirmLabelByForm(firstForm);
            modalFooter.classList.remove('d-none');
        }

        // Enhance other interactive elements
        modalBody.querySelectorAll('[data-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
        
        // Auto-focus first input
        const firstInput = modalBody.querySelector('input:not([type="hidden"]), select, textarea');
        if (firstInput && !firstInput.disabled) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }

    function displayValidationErrors(form, errors) {
        // Clear existing errors
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
        
        // Display new errors
        Object.keys(errors).forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.textContent = errors[field][0];
                input.parentNode.appendChild(feedback);
            }
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (!modal._isShown) return;
        // ESC to close (default Bootstrap behavior)
    });

    // Cleanup on modal hide
    modalEl.addEventListener('hidden.bs.modal', () => {
        if (currentRequest) {
            currentRequest.abort();
            currentRequest = null;
        }
        modalBody.innerHTML = '<div class="loading-state"><div class="spinner"></div><span>Loading...</span></div>';
        modalBody.classList.remove('has-content');
        modalFooter.classList.add('d-none');
        if (modalFooterInfo) {
            modalFooterInfo.textContent = '';
        }
        setModalSize('xl');
    });

    // Global functions for manual modal control
    window.ABANGModal = {
        setTitle: function(title) {
            if (modalTitleText) {
                modalTitleText.textContent = title;
            }
        },
        setSubtitle: function(subtitle) {
            if (modalSubtitleText) {
                modalSubtitleText.textContent = subtitle;
            }
        },
        setIcon: function(icon) {
            if (modalIcon) {
                modalIcon.className = `modal-icon fas ${icon} me-2 text-white`;
            }
        },
        setSize: function(size) {
            setModalSize(size);
        },
        show: function() {
            modal.show();
        },
        hide: function() {
            modal.hide();
        }
    };

})();
