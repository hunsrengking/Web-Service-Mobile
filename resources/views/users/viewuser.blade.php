@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <!-- User Profile Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="user-profile-header">
                                <h5 class="mb-3">{{ $user->username }}</h5>
                                <!-- Action Buttons -->
                                <div class="btn-group mb-3" role="group">
                                    <a href="{{ route('users.formedite', $user->id) }}" class="btn"
                                        style="background-color: #003399; color: white;">
                                        <i class="fa fa-edit"></i> EDIT
                                    </a>
                                    <button type="button" class="btn" style="background-color: #003399; color: white;"
                                        data-toggle="modal" data-target="#deleteConfirmModal"
                                        onclick="setDeleteAction({{ $user->id }})">
                                        <i class="fa fa-trash"></i> DELETE
                                    </button>
                                    <button type="button" class="btn" style="background-color: #003399; color: white;"
                                        data-toggle="modal" data-target="#changePasswordModal">
                                        <i class="fa fa-key"></i> CHANGE PASSWORD
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- User Information Table -->
                    <div class="row">
                        <div class="col-6">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle shadow-sm rounded">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold" style="width: 200px;">Login Name</th>
                                            <td>{{ $user->username }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold">First Name</th>
                                            <td>{{ $user->first_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold">Last Name</th>
                                            <td>{{ $user->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold">Email</th>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold">Phone</th>
                                            <td>{{ $user->phone }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-dark fw-bold">Office</th>
                                            <td>{{ $user->office ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="changePasswordForm" action="{{ route('users.changepassword', $user->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password_confirmation">Confirm New Password</label>
                        <input type="password" class="form-control" id="new_password_confirmation"
                            name="new_password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this user? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="{{ route('users.delete', $user->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
<style>
table.table {
    border-radius: 8px;
    overflow: hidden;
}

table.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

table.table td {
    background-color: #ffffff;
}

table.table-hover tbody tr:hover td {
    background-color: #f1f1f1;
    transition: background-color 0.2s ease;
}
</style>
@endsection
