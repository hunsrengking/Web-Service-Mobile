@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-12">
            <div class="card">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <hr>
                        <div class="text-center">
                            <h1 class="welcome-title mb-3">WELCOME</h1>
                            <h3 class="welcome-subtitle mb-5">Please Click Next Button to Continue</h3>

                            <div class="logo-container mb-5">
                                <img src="{{ asset('images/logo-tufu-slide.png') }}" alt="Company Logo"
                                    class="img-fluid welcome-logo">
                            </div>

                            <div class="mt-5">
                                <a href="{{ route('dashboard') }}" class="btn btn-primary welcome-button">
                                    GO TO DASHBOARD
                                    <span class="next-icon">
                                        <img src="{{ asset('images/next.svg') }}" alt="Next" class="img-fluid">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Responsive styles */
.welcome-title {
    font-weight: 700;
    font-size: 2.5rem;
    color: #003399;
}

.welcome-subtitle {
    font-size: 1.5rem;
    color: #555;
}

.welcome-logo {
    max-width: 100%;
    height: auto;
    max-height: 150px;
}

.welcome-button {
    font-size: 1.2rem;
    min-width: 300px;
    background-color: #003399;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.welcome-button:hover {
    background-color: #002266;
    transform: translateY(-2px);
}

.next-icon {
    margin-left: 10px;
    display: inline-block;
    width: 24px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .welcome-title {
        font-size: 2rem;
    }

    .welcome-subtitle {
        font-size: 1.2rem;
    }

    .welcome-button {
        min-width: 250px;
        font-size: 1rem;
        padding: 10px 20px;
    }
}

@media (max-width: 576px) {
    .welcome-title {
        font-size: 1.8rem;
    }

    .welcome-subtitle {
        font-size: 1rem;
    }

    .welcome-button {
        min-width: 200px;
        padding: 8px 16px;
    }

    .next-icon {
        width: 20px;
    }
}
</style>
@endsection

@section('scripts')
<script src="{{ asset('js/dashboard/dashboard-1.js') }}"></script>
@endsection