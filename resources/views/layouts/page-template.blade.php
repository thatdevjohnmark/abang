@extends('layouts.sidebar')

@section('title', $title ?? 'Page')

@section('content')
<div class="container-fluid px-4 py-6">
    {{-- Page Header --}}
    <x-page-header 
        :title="$pageTitle ?? 'Page Title'"
        :subtitle="$pageSubtitle ?? null"
        :icon="$pageIcon ?? 'fas fa-file'"
        :buttonText="$actionButtonText ?? null"
        :buttonAction="$actionButtonAction ?? null"
        :totalCount="$totalCount ?? null"
    />

    {{-- Search and Filter Section --}}
    @if(isset($showSearchFilter) && $showSearchFilter)
        <x-search-filter 
            :route="$searchRoute ?? route('drivers.list')"
            :searchPlaceholder="$searchPlaceholder ?? 'Search...'"
            :searchValue="request('search')"
            :statusOptions="$statusOptions ?? []"
            :statusValue="request('status')"
            :quickFilters="$quickFilters ?? []"
            :totalItems="$totalItems ?? 0"
            :currentPage="$currentPage ?? []"
        />
    @endif

    {{-- Data Table --}}
    <x-data-table 
        :headers="$tableHeaders ?? []"
        :rows="$tableRows ?? []"
        :emptyState="$emptyState ?? null"
        :pagination="$pagination ?? null"
    >
        {{ $tableContent ?? '' }}
    </x-data-table>
</div>

{{-- Include any modals --}}
@if(isset($modals))
    @foreach($modals as $modal)
        @include($modal)
    @endforeach
@endif
@endsection

@push('scripts')
    {{-- Page specific scripts --}}
    @if(isset($pageScripts))
        @foreach($pageScripts as $script)
            <script src="{{ $script }}"></script>
        @endforeach
    @endif
    
    {{-- Custom page scripts --}}
    @if(isset($customScripts))
        {!! $customScripts !!}
    @endif
@endpush
