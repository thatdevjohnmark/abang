@extends('layouts.sidebar')

@section('title', 'Modal Forms Demo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h2 class="page-title">Modal Forms Demo</h2>
                <p class="page-subtitle">Click the buttons below to open the modal forms</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <h4 class="mb-4">Create New Users</h4>
                            <p class="text-muted mb-4">Use these compact modal forms to quickly create new drivers and operators</p>
                            
                            <div class="d-flex justify-content-center gap-3">
                                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createDriverModal">
                                    <i class="fas fa-user-plus me-2"></i>
                                    Create New Driver
                                </button>
                                
                                <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
                                    <i class="fas fa-user-cog me-2"></i>
                                    Create New Operator
                                </button>
                            </div>
                            
                            <div class="mt-4">
                                <small class="text-muted">
                                    These modals provide a clean, compact interface without page navigation
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include the modal forms -->
@include('modals.create-forms')
@endsection
