@extends('layouts.sidebar')

@section('content')
<div class="container">
    <h1>Operator Details</h1>
    @if(isset($operator))
        <div class="card mb-3">
            <div class="card-header">
                <strong>{{ $operator->name }}</strong>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $operator->id }}</p>
                <p><strong>Email:</strong> {{ $operator->email }}</p>
                <p><strong>Phone:</strong> {{ $operator->phone }}</p>
                <p><strong>Status:</strong> {{ $operator->status }}</p>
                <p><strong>Created At:</strong> {{ $operator->created_at }}</p>
                <p><strong>Updated At:</strong> {{ $operator->updated_at }}</p>
                <!-- Add more fields as needed -->
            </div>
        </div>
        <a href="{{ route('operators.list') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('operators.edit', $operator->id) }}" class="btn btn-primary">Edit Operator</a>
    @else
        <div class="alert alert-warning">
            Operator details not found.
        </div>
    @endif
</div>
@endsection