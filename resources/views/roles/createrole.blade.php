@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Role</h4>
                    <hr>
                </div>
                <div class="card-body">
                    <div class="form-validation">
                        <form class="form-valide" action="{{ route('roles.create') }}" method="POST"
                            id="user-create-form">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <!-- name -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="name">Name
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="name" name="name" required>
                                            @error('name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- FirstName -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Description
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="description" name="description"
                                                required>
                                            @error('description')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Action Buttons -->
                            <div class="mt-4 text-center">
                                <a href="{{ route('users.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary"
                                    style="background-color: #003399">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection