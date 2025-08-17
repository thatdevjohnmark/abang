  <div class="modal fade" id="editOperatorModal-{{ $operator->id }}" tabindex="-1" aria-labelledby="editOperatorModalLabel-{{ $operator->id }}" aria-hidden="true">
                                      <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title fw-bold" id="editOperatorModalLabel-{{ $operator->id }}">
                                              <i class="fas fa-user-edit me-2 text-primary"></i>Edit Operator
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <form action="{{ route('operators.update', $operator->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                              <div class="row g-3">
                                                <div class="col-md-6">
                                                  <label for="name-{{ $operator->id }}" class="text-start form-label fw-semibold">Operator Name</label>
                                                  <input type="text" class="form-control" id="name-{{ $operator->id }}" name="name" required value="{{ old('name', $operator->name) }}">
                                                  @error('name')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                  @enderror
                                                </div>
                                                <div class="col-md-6">
                                                  <label for="email-{{ $operator->id }}" class="form-label fw-semibold">Operator Email</label>
                                                  <input type="email" class="form-control" id="email-{{ $operator->id }}" name="email" required value="{{ old('email', $operator->email) }}">
                                                  @error('email')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                  @enderror
                                                </div>
                                                <div class="col-md-6">
                                                  <label for="password-{{ $operator->id }}" class="form-label fw-semibold">Password <span class="text-muted fw-normal">(leave blank to keep current)</span></label>
                                                  <input type="password" class="form-control" id="password-{{ $operator->id }}" name="password" autocomplete="new-password">
                                                  @error('password')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                  @enderror
                                                </div>
                                                <div class="col-md-6">
                                                  <label for="status-{{ $operator->id }}" class="form-label fw-semibold">Status</label>
                                                  <select class="form-select" id="status-{{ $operator->id }}" name="status" required>
                                                    <option value="active" {{ old('status', $operator->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ old('status', $operator->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                  </select>
                                                  @error('status')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                  @enderror
                                                </div>
                                                <div class="col-md-12">
                                                  <label for="profile_picture-{{ $operator->id }}" class="form-label fw-semibold">Profile Picture (optional)</label>
                                                  <input type="file" class="form-control" id="profile_picture-{{ $operator->id }}" name="profile_picture" accept="image/*">
                                                  @error('profile_picture')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                  @enderror
                                                  @if($operator->profile_picture)
                                                    <div class="mt-2">
                                                      <img src="{{ asset('storage/' . $operator->profile_picture) }}" alt="Profile Picture" class="rounded-circle border" style="width:60px;height:60px;object-fit:cover;">
                                                      <span class="text-muted small ms-2">Current photo</span>
                                                    </div>
                                                  @endif
                                                </div>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="submit" class="btn btn-primary px-4 fw-semibold">Update Operator</button>
                                              <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                          </form>
                                        </div>
                                      </div>
                                    </div>