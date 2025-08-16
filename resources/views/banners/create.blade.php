@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Create Banner</h4>
                    <hr>
                </div>
                <div class="card-body">
                    <div class="form-validation">
                        <form class="form-valide" action="{{ route('banners.store') }}" method="POST"
                            id="banner-create-form" enctype="multipart/form-data">
                            @csrf
                            <div class=" row">
                                <div class="col-xl-6">
                                    <!-- Title -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="title">Title
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="title" name="title"
                                                placeholder="Enter banner title" required>
                                            @error('title')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Image -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Image
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="file" class="form-control" id="image" name="image" required>
                                            @error('image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Description -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Description
                                        </label>
                                        <div class="col-lg-6">
                                            <textarea class="form-control" id="description" name="description" rows="4"
                                                placeholder="description"></textarea>
                                            @error('description')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Action Buttons -->
                            <div class="mt-4 text-center">
                                <a href="{{ route('banners.index')}}" class="btn btn-light">Cancel</a>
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