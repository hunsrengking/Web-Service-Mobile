<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUFU</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.ico') }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
    }

    .login-container {
        display: flex;
        min-height: 100vh;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-form {
        display: flex;
        width: 100%;
        max-width: 1000px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        flex-direction: column;
    }

    .login-left {
        width: 100%;
        padding: 40px;
        background-color: white;
    }

    .login-left h2 {
        margin-bottom: 30px;
    }

    .login-right {
        width: 100%;
        background-color: #132d65;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 40px 20px;
    }

    .login-right h1 {
        font-size: 3rem;
        letter-spacing: -3px;
        margin-bottom: 10px;
    }

    .login-right p {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }

    .form-control {
        margin-bottom: 20px;
    }

    .form-control::placeholder {
        color: #6c757d;
    }

    .btn-primary {
        background-color: #003399;
        border: none;
        width: 100%;
        max-width: 150px;
        box-shadow: none;
        position: relative;
    }

    .btn-primary .spinner {
        display: none;
        margin-right: 8px;
    }

    .btn-primary.loading .spinner {
        display: inline-block;
        animation: spin 1s linear infinite;
    }

    .btn-primary.loading .btn-text {
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .language-selector {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .language-selector select {
        padding: 5px;
    }

    .input-container {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 10px;
        top: 25%;
        transform: translateY(-50%);
        color: #132d65;
    }

    .form-control {
        padding-left: 40px;
    }

    .title {
        position: relative;
        font-size: 24px;
        font-weight: 500;
        color: #333;
    }

    .title::before {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 25px;
        background: #003399;
    }

    .input-box {
        display: flex;
        align-items: center;
        height: 50px;
        width: 100%;
        margin: 10px 0;
        position: relative;
    }

    .input-box input {
        height: 100%;
        width: 100%;
        outline: none;
        border: none;
        font-size: 16px;
        font-weight: 500;
        border-bottom: 2px solid rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        padding: 0 30px;
    }

    .language-selector {
        position: absolute;
        top: 20px;
        right: 20px;
        font-family: Arial, sans-serif;
    }

    .language-selector label {
        font-weight: bold;
        font-size: 0.9rem;
        margin-right: 10px;
    }

    .language-selector select {
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 5px 10px;
        font-size: 0.9rem;
        color: #495057;
        background-color: #fff;
        cursor: pointer;
        outline: none;
        transition: border-color 0.3s ease;
    }

    .language-selector select:hover,
    .language-selector select:focus {
        border-color: #003399;
    }

    .form-error {
        position: fixed;
        top: 20px;
        right: 20px;
        max-width: 350px;
        width: auto;
        min-width: 250px;
        padding: 15px 20px;
        border-radius: 8px;
        color: #951d32;
        background-color: #fed6dd;
        border: 1px solid #fdc1cc;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1040;
        display: none;
        animation: fadeIn 0.3s ease-in-out;
        font-size: 14px;
        line-height: 1.5;
        word-wrap: break-word;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fa-exclamation-circle {
        margin-right: 8px;
    }

    /* Media Queries for Responsiveness */
    @media (min-width: 768px) {
        .login-form {
            flex-direction: row;
        }

        .login-left {
            width: 50%;
        }

        .login-right {
            width: 50%;
        }

        .login-right h1 {
            font-size: 5rem;
            letter-spacing: -5px;
        }

        .login-right p {
            font-size: 1.5rem;
        }

        .btn-primary {
            width: 40%;
        }
    }

    @media (max-width: 576px) {
        .login-left {
            padding: 30px 20px;
        }

        .login-right h1 {
            font-size: 2.5rem;
            letter-spacing: -2px;
        }

        .login-right p {
            font-size: 1rem;
        }

        .language-selector {
            position: static;
            margin-bottom: 20px;
            text-align: right;
        }

        .title {
            font-size: 20px;
        }

        .form-error {
            padding: 8px 12px;
            font-size: 14px;
        }
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-form">
            <!-- Left Side: Form -->
            <div class="login-left">
                <div class="language-selector">
                    <label for="language">Change language:</label>
                    <select id="language">
                        <option value="english">English</option>
                        <option value="khmer">Khmer</option>
                    </select>
                    <div id="error-message" class="form-error"
                        style="{{ $errors->any() ? 'display: block;' : 'display: none;' }}">
                        <i class="fas fa-exclamation-circle"></i>
                        @if($errors->has('username'))
                        {{ $errors->first('username') }}
                        @elseif($errors->has('password'))
                        {{ $errors->first('password') }}
                        @else
                        Please try again, your credentials are not valid.
                        @endif
                    </div>
                </div>
                <center><img src="{{ asset('images/logo-tufu.png') }}" alt="TUFU Logo" width="150px" height="130px">
                </center>
                <div class="title">
                    Login
                </div>
                <br>
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    <div class="input-box">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username"
                            value="{{ old('username') }}" required autofocus>
                    </div>

                    <div class="input-box">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                    </div>

                    <center>
                        <button type="submit" class="btn btn-primary" id="loginButton">
                            <i class="fas fa-circle-notch spinner"></i>
                            <span class="btn-text">Login</span>
                        </button>
                    </center>
                </form>
            </div>

            <!-- Right Side: Branding -->
            <div class="login-right">
                <h1>TUFU</h1>
                <p>For Customer Success</p>
                <p>Let's get connected</p>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const loginButton = document.getElementById('loginButton');
        loginButton.classList.add('loading');
        loginButton.querySelector('.btn-text').textContent = 'Logging in...';
        loginButton.disabled = true;
    });
    </script>
</body>

</html>
