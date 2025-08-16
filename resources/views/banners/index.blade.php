@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Banner</h4>
                </div>
                <div class="card-body">
                    <!-- Filter Section - Single Row Layout -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <input type="text" class="form-control" placeholder="Filter by Name">
                            </div>
                            <div>
                                <a href="{{ route('banners.create') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Create Banner
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-primary">
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($banners as $banner)
                                <tr onclick="window.location='{{ route('banners.show', $banner->id) }}'"
                                    style="cursor: pointer;"
                                    class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td>{{ $banner->title }}</td>
                                    <td>
                                        @if($banner->image)
                                        <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}"
                                            style="max-width: 50px; max-height: 50px; object-fit: cover;">
                                        @else
                                        No Image
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($banner->description, 50) }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $banner->status_id == 1 ? 'success' : ($banner->status_id == 2 ? 'warning' : 'black') }}">
                                            {{ $banner->status_id == 1 ? 'Active' :($banner->status_id == 2 ? 'Pending' : 'Disabled')}}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Left-aligned Pagination -->
                    <div class="mt-4">
                        {{ $banners->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Add hover effect for table rows */
tbody tr:hover {
    background-color: #f8f9fa;
    /* Light gray background on hover */
    transform: translateY(-1px);
    /* Slight lift effect */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    /* Subtle shadow */
}

/* Smooth transition for hover effects */
tbody tr {
    transition: all 0.2s ease;
}

/* Make sure images don't overflow their container */
td img {
    border-radius: 4px;
}
</style>
@endsection
