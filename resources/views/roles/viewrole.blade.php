@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="d-flex align-items-center">
                                        <span class="font-weight-bold mr-2">Role Name:</span>
                                        <h5 class="mb-1">{{ $role->name }}</h5>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="font-weight-bold mr-2">Description:</span>
                                        <p class="text-muted mb-0">
                                            {{ $role->description ?? 'No description available' }}</p>
                                    </div>
                                </div>
                                <!-- Action Buttons aligned to right -->
                                <div class="btn-group" role="group">
                                    <button id="editBtn" class="btn" style="background-color: #003399; color: white;">
                                        <i class="fa fa-edit"></i> EDIT
                                    </button>
                                    <button type="button" class="btn" style="background-color: #003399; color: white;"
                                        data-toggle="modal" data-target="#disableConfirmModal">
                                        <i class="fa fa-ban"></i> DISABLE
                                    </button>
                                    <button type="button" class="btn" style="background-color: #003399; color: white;"
                                        data-toggle="modal" data-target="#deleteConfirmModal">
                                        <i class="fa fa-trash"></i> DELETE
                                    </button>
                                </div>
                            </div>
                            <!-- Permissions Section with Checkboxes -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5>Permissions</h5>
                                </div>
                                <div class="card-body">
                                    <form id="permissionsForm">
                                        <div class="row">
                                            <!-- Main Permissions -->
                                            <div class="col-md-6">
                                                <h6 class="mb-3">Main Permissions</h6>
                                                <div class="list-group">
                                                    @foreach($permissions as $permission)
                                                    <div
                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span>{{ $permission->name }}</span>
                                                        <div class="form-check">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox"
                                                                id="{{ Str::slug($permission->name) }}"
                                                                name="permissions[]" value="{{ $permission->name }}"
                                                                @if($role->hasPermissionTo($permission->name)) checked
                                                            @endif
                                                            disabled>
                                                            <label class="form-check-label"
                                                                for="{{ Str::slug($permission->name) }}"></label>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <!-- Loan Reschedule Permissions -->
                                            <div class="col-md-6">
                                                <h6 class="mb-3">Loan Reschedule Permissions</h6>
                                                <div class="list-group">
                                                    @foreach($permissions as $permission)
                                                    <div
                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span>{{ $permission->name }}</span>
                                                        <div class="form-check">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox"
                                                                id="{{ Str::slug($permission->name) }}"
                                                                name="permissions[]" value="{{ $permission->name }}"
                                                                @if($role->hasPermissionTo($permission->name)) checked
                                                            @endif
                                                            disabled>
                                                            <label class="form-check-label"
                                                                for="{{ Str::slug($permission->name) }}"></label>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Centered Action buttons (hidden by default) -->
                                        <div id="formActions" class="mt-4 d-none text-center">
                                            <button type="button" id="cancelBtn" class="btn btn-warning mr-2">
                                                <i class="fa fa-times"></i> CANCEL
                                            </button>
                                            <button type="submit" class="btn btn-primary"
                                                style="background-color: #003399;">
                                                <i class="fa fa-check"></i> SUBMIT
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtn = document.getElementById('editBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const formActions = document.getElementById('formActions');
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    const form = document.getElementById('permissionsForm');

    editBtn.addEventListener('click', function() {
        // Enable all checkboxes
        checkboxes.forEach(checkbox => {
            checkbox.disabled = false;
        });

        // Show action buttons
        formActions.classList.remove('d-none');

        // Change edit button to view mode
        editBtn.innerHTML = '<i class="fa fa-eye"></i> VIEW';
        editBtn.id = 'viewBtn';

        // Add click handler for the new view button
        document.getElementById('viewBtn').addEventListener('click', function() {
            // Disable all checkboxes
            checkboxes.forEach(checkbox => {
                checkbox.disabled = true;
            });

            // Hide action buttons
            formActions.classList.add('d-none');

            // Change back to edit button
            this.innerHTML = '<i class="fa fa-edit"></i> EDIT';
            this.id = 'editBtn';
        });
    });

    cancelBtn.addEventListener('click', function() {
        // Disable all checkboxes
        checkboxes.forEach(checkbox => {
            checkbox.disabled = true;
        });

        // Hide action buttons
        formActions.classList.add('d-none');

        // Change view button back to edit button
        const viewBtn = document.getElementById('viewBtn');
        if (viewBtn) {
            viewBtn.innerHTML = '<i class="fa fa-edit"></i> EDIT';
            viewBtn.id = 'editBtn';
        }
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        // Handle form submission here (AJAX or regular form submit)
        alert('Permissions updated successfully!');

        // After submission, return to view mode
        checkboxes.forEach(checkbox => {
            checkbox.disabled = true;
        });
        formActions.classList.add('d-none');
        const viewBtn = document.getElementById('viewBtn');
        if (viewBtn) {
            viewBtn.innerHTML = '<i class="fa fa-edit"></i> EDIT';
            viewBtn.id = 'editBtn';
        }
    });
});
</script>
@endsection
