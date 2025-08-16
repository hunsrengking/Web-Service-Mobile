@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">List of Product</h4>
                </div>
                <div class="card-body">
                    <!-- Filter Section - Single Row Layout -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <input type="text" class="form-control" placeholder="Filter by Name">
                            </div>
                            <div>
                                <a href="{{ route('users.formcreate') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Post New Product
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-primary">
                                <tr>
                                    <th scope="col">First Name</th>
                                    <th scope="col">Last Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr onclick="window.location='{{ route('users.view', $user->id) }}'"
                                    style="cursor: pointer;"
                                    class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td>{{ $user->first_name }}</td>
                                    <td>{{ $user->last_name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Left-aligned Pagination -->
                    <div class="mt-4">
                        {{ $users->links('pagination::bootstrap-4') }}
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
</style>
@endsection
