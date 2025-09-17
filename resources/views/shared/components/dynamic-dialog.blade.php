<!-- Dynamic Dialog Component -->
<div class="modal fade" id="dynamicModal" tabindex="-1" aria-labelledby="dynamicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamicModalLabel">
                    <i class="modal-icon me-2"></i>
                    <span class="modal-title-text">Modal Title</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="dynamicModalBody">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="dynamicModalConfirm">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Alert Component -->
<div class="modal fade" id="dynamicAlert" tabindex="-1" aria-labelledby="dynamicAlertLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamicAlertLabel">
                    <i class="modal-icon me-2"></i>
                    <span class="modal-title-text">Alert</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="dynamicAlertBody">
                <!-- Alert content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
// Dynamic Modal Functions
function showDynamicModal(title, content, icon = 'fa-info-circle', confirmText = 'Confirm', confirmCallback = null) {
    const modal = document.getElementById('dynamicModal');
    const modalTitle = modal.querySelector('.modal-title-text');
    const modalIcon = modal.querySelector('.modal-icon');
    const modalBody = document.getElementById('dynamicModalBody');
    const confirmBtn = document.getElementById('dynamicModalConfirm');
    
    modalTitle.textContent = title;
    modalIcon.className = `fas ${icon} me-2`;
    modalBody.innerHTML = content;
    confirmBtn.textContent = confirmText;
    
    // Clear previous event listeners
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
    
    if (confirmCallback) {
        newConfirmBtn.addEventListener('click', confirmCallback);
    }
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}

function showDynamicAlert(title, message, icon = 'fa-exclamation-triangle', type = 'warning') {
    const alert = document.getElementById('dynamicAlert');
    const alertTitle = alert.querySelector('.modal-title-text');
    const alertIcon = alert.querySelector('.modal-icon');
    const alertBody = document.getElementById('dynamicAlertBody');
    
    alertTitle.textContent = title;
    alertIcon.className = `fas ${icon} me-2 text-${type === 'error' ? 'danger' : type}`;
    alertBody.innerHTML = `<p class="mb-0">${message}</p>`;
    
    const bsAlert = new bootstrap.Modal(alert);
    bsAlert.show();
}

// Global function to update modal meta
function updateModalMeta(icon, title, footerInfo = '') {
    const modalIcon = document.querySelector('.modal-icon');
    const modalTitle = document.querySelector('.modal-title-text');
    const modalFooterInfo = document.querySelector('.modal-footer-info');
    
    if (modalIcon) modalIcon.className = `fas ${icon} me-2`;
    if (modalTitle) modalTitle.textContent = title;
    if (modalFooterInfo) modalFooterInfo.textContent = footerInfo;
}

// Auto-show alerts from session
document.addEventListener('DOMContentLoaded', function() {
    // Check for session alerts
    @if(session('alert'))
        showDynamicAlert(
            '{{ session("alert.title", "Alert") }}',
            '{{ session("alert.message") }}',
            '{{ session("alert.icon", "fa-info-circle") }}',
            '{{ session("alert.type", "info") }}'
        );
    @endif
    
    // Check for session success messages
    @if(session('success'))
        showDynamicAlert(
            'Success',
            '{{ session("success") }}',
            'fa-check-circle',
            'success'
        );
    @endif
    
    // Check for session error messages
    @if(session('error'))
        showDynamicAlert(
            'Error',
            '{{ session("error") }}',
            'fa-exclamation-circle',
            'error'
        );
    @endif
});
</script>
