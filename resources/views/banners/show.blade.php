@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <!-- Banner Header -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="banner-header">
                                <h5 class="mb-3">{{ $banner->title }}</h5>
                                <!-- Action Buttons -->
                                <div class="btn-group mb-3" role="group">
                                    <a href="{{ route('banners.edit', $banner->id) }}" class="btn"
                                        style="background-color: #003399; color: white;">
                                        <i class="fa fa-edit"></i> EDIT
                                    </a>
                                    <button type="button" class="btn" style="background-color: #003399; color: white;"
                                        data-toggle="modal" data-target="#deleteConfirmModal"
                                        onclick="setDeleteAction({{ $banner->id }})">
                                        <i class="fa fa-trash"></i> DELETE
                                    </button>

                                    @if ($banner->status_id == 1)
                                    <!-- Banner Enabled, show Disable button -->
                                    <form action="{{ route('banners.disable', $banner->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn"
                                            style="background-color: #003399; color: white;">
                                            <i class="fa fa-key"></i> DISABLE
                                        </button>
                                    </form>
                                    @elseif ($banner->status_id == 2)
                                    <!-- Banner Disabled, show Enable button -->
                                    <form action="{{ route('banners.active', $banner->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn"
                                            style="background-color: #003399; color: white;">
                                            <i class="fa fa-check"></i> Active
                                        </button>
                                    </form>
                                    @elseif ($banner->status_id == 3)
                                    <!-- Banner Disabled, show Enable button -->
                                    <form action="{{ route('banners.enable', $banner->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn"
                                            style="background-color: #003399; color: white;">
                                            <i class="fa fa-check"></i> ENABLE
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Banner Information Table -->
                    <div class="row">
                        <div class="col-6">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="bg-light font-weight-bold" style="width: 200px;">Title:</td>
                                            <td>{{ $banner->title }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bg-light font-weight-bold">Description:</td>
                                            <td>{{ $banner->description ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="bg-light font-weight-bold">Status:</td>
                                            <td>
                                                @if ($banner->status_id == 1)
                                                <span class="badge badge-success">Active</span>
                                                @elseif ($banner->status_id == 2)
                                                <span class="badge badge-warning">Pending</span>
                                                @else
                                                <span class="badge badge-dark">Disable</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="bg-light font-weight-bold">Image:</td>
                                            <td>
                                                @if($banner->image)
                                                <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner Image"
                                                    style="max-width: 200px;">
                                                @else
                                                N/A
                                                @endif
                                            </td>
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
                Are you sure you want to delete "{{ $banner->title }}"? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="{{ route('banners.destroy', $banner->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
