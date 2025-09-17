<!-- Include Loading Modal -->
@include('shared.layouts.partials.loading-modal')

<!-- Global Modal -->
<div class="modal fade" id="abangGlobalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modern-modal">
    <div class="modal-content modern-modal-content">

      <!-- Modal Header -->
      <div class="modal-header modern-modal-header">
        <div class="modal-title-container">
          <h5 class="modal-title" id="abangGlobalModalLabel">
            <span class="modal-title-text"></span>
          </h5>
          <p class="modal-subtitle">
            <span class="modal-subtitle-text"></span>
          </p>
        </div>
        <button type="button" class="btn-close modern-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body modern-modal-body">
        <div class="loading-state">
          <div class="spinner"></div>
          <span>Loading...</span>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer modern-modal-footer d-none">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          Cancel
        </button>
        <button type="button" class="btn btn-primary" id="modalPrimaryAction">
          Confirm
        </button>
      </div>

    </div>
  </div>
</div>

<style>
/* Modern Modal */
.modern-modal {
}

/* Fixed size and centering */
.modal-dialog.modern-modal {
  max-width: 950px;
  width: 950px;
  margin-left: auto;
  margin-right: auto;
}

/* Modal content fixed height with flexible body */
.modern-modal-content {
  border: none;
  border-radius: 14px;
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
  background: #fff;
  overflow: hidden;
  height: 600px;
  display: flex;
  flex-direction: column;
}

/* Header */
.modern-modal-header {
  padding: 20px 24px 12px;
  border-bottom: 1px solid #f1f3f4;
  background: #fff;
}

.modal-title {
  font-size: 1.2rem;
  font-weight: 600;
  margin: 0 0 4px;
  color: #111827;
}

.modal-subtitle {
  font-size: 0.875rem;
  color: #6b7280;
  margin: 0;
}

/* Close Button */
.modern-close {
  background: none;
  border: none;
  font-size: 1.25rem;
  color: #6b7280;
  cursor: pointer;
  transition: color 0.2s;
}
.modern-close:hover {
  color: #374151;
}

/* Body */
.modern-modal-body {
  padding: 12px 16px;
  color: #374151;
  flex: 1 1 auto;
  overflow: auto;
}

/* Compact form styling inside modal body */
.modern-modal-body .form-label {
  margin-bottom: 0.25rem;
  font-size: 0.875rem;
}

.modern-modal-body .form-control,
.modern-modal-body .form-select {
  padding: 0.375rem 0.5rem;
  font-size: 0.875rem;
  border-radius: 0.375rem;
}

.modern-modal-body .btn {
  padding: 0.375rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.375rem;
}

/* Tighter gutters and margins for rows/sections */
.modern-modal-body .row.g-3 {
  --bs-gutter-x: 0.75rem;
  --bs-gutter-y: 0.5rem;
}

.modern-modal-body .mb-4,
.modern-modal-body .mb-5 {
  margin-bottom: 0.75rem !important;
}

/* Remove earlier generic dialog sizing in favor of fixed width above */
/* Dialog sizing per request */
.modal-dialog {
  width: 100%;
}

@media (min-width: 768px) {
  .modal-dialog {
    width: 100%;
  }
}

/* Large size */
@media (min-width: 992px) {
  .modal-dialog.modal-lg {
    max-width: 800px;
  }
}

.loading-state {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  color: #6b7280;
  font-size: 0.9rem;
}

.spinner {
  width: 18px;
  height: 18px;
  border: 2px solid #e5e7eb;
  border-top: 2px solid #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Footer */
.modern-modal-footer {
  border-top: 1px solid #f1f3f4;
  padding: 16px 20px;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  background: #fafafa;
}

.modern-btn-secondary {
  background: #fff;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  padding: 8px 16px;
  font-size: 0.875rem;
  color: #374151;
  transition: all 0.2s ease;
}
.modern-btn-secondary:hover {
  background: #f9fafb;
}

.modern-btn-primary {
  background: #3b82f6;
  border: none;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 0.875rem;
  font-weight: 500;
  color: #fff;
  transition: all 0.2s ease;
}
.modern-btn-primary:hover {
  background: #2563eb;
  box-shadow: 0 4px 10px rgba(59, 130, 246, 0.25);
}

/* Animations */
.modal.fade .modal-dialog {
  transform: translateY(-20px);
  transition: transform 0.3s ease, opacity 0.3s ease;
  opacity: 0;
}
.modal.show .modal-dialog {
  transform: translateY(0);
  opacity: 1;
}

/* Backdrop */


/* Responsive */
@media (max-width: 860px) {
  .modal-dialog.modern-modal {
    width: calc(100% - 32px);
    max-width: calc(100% - 32px);
  }
  .modern-modal-content {
    height: auto;
    max-height: calc(100vh - 64px);
  }
}
</style>
