@extends('layouts.sidebar')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center shadow" style="width:44px;height:44px;">
                <i class="fas fa-file-alt text-white fs-4"></i>
            </span>
            <h2 class="mb-0 fw-bold" style="font-size:1.7rem;letter-spacing:0.01em;">
                Reports
            </h2>
        </div>
        <button class="btn btn-outline-primary d-flex align-items-center gap-2 shadow-sm px-4 py-2">
            <svg class="me-1" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Export CSV
        </button>
    </div>

    <div class="bg-white rounded-4 shadow-sm p-4 border border-2 border-light">
        <form class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Date From</label>
                <input type="date" class="form-control border-primary-subtle shadow-sm" />
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Date To</label>
                <input type="date" class="form-control border-primary-subtle shadow-sm" />
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Report Type</label>
                <select class="form-select border-primary-subtle shadow-sm">
                    <option>All</option>
                    <option>Sales</option>
                    <option>Users</option>
                    <option>Transactions</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100 shadow-sm fw-semibold">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>

        <div class="table-responsive rounded-4 border border-2 border-light shadow-sm">
            <table class="table align-middle mb-0 table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-secondary">#</th>
                        <th>Report Name</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td class="fw-medium text-dark">Monthly Sales</td>
                        <td class="text-secondary">2024-06-01</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill">Sales</span>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-3 py-2 rounded-pill">Completed</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-link text-primary fw-semibold p-0 text-decoration-underline">View</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td class="fw-medium text-dark">User Registrations</td>
                        <td class="text-secondary">2024-06-01</td>
                        <td>
                            <span class="badge bg-purple bg-opacity-10 text-purple fw-semibold px-3 py-2 rounded-pill" style="background-color:#f3e8ff;color:#6f42c1;">Users</span>
                        </td>
                        <td>
                            <span class="badge bg-warning bg-opacity-10 text-warning fw-semibold px-3 py-2 rounded-pill">Pending</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-link text-primary fw-semibold p-0 text-decoration-underline">View</button>
                        </td>
                    </tr>
                    <!-- Add more rows as needed -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection