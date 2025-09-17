<!-- Loading Modal -->
<div class="modal fade" id="abangLoadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content loading-modal-content">
      <div class="modal-body text-center py-5">
        <div class="loading-spinner mb-3">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
        <h5 class="loading-title mb-2">Processing...</h5>
        <p class="loading-message text-muted mb-0">Please wait while we process your request</p>
      </div>
    </div>
  </div>
</div>

<style>
/* Loading Modal Styles */
.loading-modal-content {
  border: none;
  border-radius: 16px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
  background: #fff;
  max-width: 320px;
  margin: 0 auto;
}

.loading-spinner .spinner-border {
  width: 3rem;
  height: 3rem;
  border-width: 0.3rem;
}

.loading-title {
  color: #374151;
  font-weight: 600;
  font-size: 1.1rem;
}

.loading-message {
  font-size: 0.9rem;
  color: #6b7280;
}

/* Enhanced spinner animation */
.spinner-border {
  animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
  to {
    transform: rotate(360deg);
  }
}

/* Backdrop styling for loading modal */
#abangLoadingModal .modal-backdrop {
  background-color: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(2px);
}

/* Button loading states */
.btn-loading {
  position: relative;
  pointer-events: none;
}

.btn-loading::after {
  content: "";
  position: absolute;
  width: 16px;
  height: 16px;
  top: 50%;
  left: 50%;
  margin-left: -8px;
  margin-top: -8px;
  border: 2px solid transparent;
  border-top-color: #ffffff;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

.btn-loading .btn-text {
  opacity: 0;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Form loading overlay */
.form-loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  border-radius: 8px;
}

.form-loading-overlay .spinner-border {
  width: 2rem;
  height: 2rem;
  border-width: 0.2rem;
}
</style>
