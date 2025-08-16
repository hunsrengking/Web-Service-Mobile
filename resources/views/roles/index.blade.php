@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <div>
                                <a href="{{ route('roles.formcreate') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Add Role
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-primary">
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roles as $role)
                                <tr onclick="window.location='{{ route('roles.view', $role->id) }}'"
                                    style="cursor: pointer;"
                                    class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->guard_name  }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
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