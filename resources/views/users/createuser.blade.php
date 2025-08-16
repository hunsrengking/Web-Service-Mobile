@extends('layouts.app')

@section('title', env('APP_NAME'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Create Users</h4>
                    <hr>
                </div>
                <div class="card-body">
                    <div class="form-validation">
                        <form class="form-valide" action="{{ route('users.create') }}" method="POST"
                            id="user-create-form">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <!-- Username -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="username">Username
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="username" name="username"
                                                placeholder="Enter a username.." required>
                                            @error('username')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- FirstName -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">First Name
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="first_name" name="first_name"
                                                placeholder="Enter first name.." required>
                                            @error('first_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- LastName -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Last Name
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="last_name" name="last_name"
                                                placeholder="Enter last name.." required>
                                            @error('last_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Email -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="email">Email
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="Your valid email.." required>
                                            @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Phone -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="phone">Phone Number
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="phone" name="phone"
                                                placeholder="Your valid phone number.." required>
                                            @error('phone')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Auto generate password -->
                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label" for="auto_generate_password">
                                            Auto generate password
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <!-- <div class="form-check"> -->
                                            <input class="" type="checkbox" id="auto_generate_password"
                                                name="auto_generate_password" checked>
                                            <!-- </div> -->
                                        </div>
                                    </div>
                                    <!-- Password fields -->
                                    <div id="password-fields" style="display: none;">
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label" for="password">Password
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="password" class="form-control" id="password"
                                                    name="password" placeholder="Enter password (min 8 characters)">
                                                <small class="form-text text-muted">Minimum 8 characters with at least
                                                    one letter and one number</small>
                                                @error('password')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label" for="password_confirmation">
                                                Confirm Password
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="password" class="form-control" id="password_confirmation"
                                                    name="password_confirmation" placeholder="Confirm password">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Role Selection -->
                                <div class="col-xl-6">
                                    <div class="row mb-3">
                                        <div class="col-lg-5">
                                            <label class="form-label fw-bold">Available Roles</label>
                                            <select id="available-roles" class="form-control" multiple size="8">
                                                @foreach($availableRoles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div
                                            class="col-lg-2 d-flex flex-column justify-content-center align-items-center">
                                            <button type="button" id="add-role"
                                                class="btn btn-primary mb-2">&gt;&gt;</button>
                                            <button type="button" id="remove-role"
                                                class="btn btn-primary">&lt;&lt;</button>
                                        </div>

                                        <div class="col-lg-5">
                                            <label class="form-label fw-bold">Selected Roles<span
                                                    class="text-danger">*</span></label>
                                            <select id="selected-roles" class="form-control" multiple size="8"></select>
                                            <input type="hidden" name="roles" id="selected-roles-input">
                                            @error('roles')
                                            <div class="invalid-feedback d-block">Please select at least one role</div>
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

<!-- Include EmailJS and jQuery -->
<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3.2.0/dist/email.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
// Initialize EmailJS with your user ID
emailjs.init('service_79inyf3');

$(document).ready(function() {
    // Password toggle functionality
    $('#auto_generate_password').on('change', function() {
        if ($(this).is(':checked')) {
            $('#password-fields').hide();
            $('#password, #password_confirmation').val('').removeAttr('required');
        } else {
            $('#password-fields').show();
            $('#password, #password_confirmation').attr('required', 'required');
        }
    });

    // Role selection functionality
    $('#add-role').on('click', function() {
        $('#available-roles option:selected').each(function() {
            $(this).remove().appendTo('#selected-roles');
        });
        updateSelectedRolesInput();
    });

    $('#remove-role').on('click', function() {
        $('#selected-roles option:selected').each(function() {
            $(this).remove().appendTo('#available-roles');
        });
        updateSelectedRolesInput();
    });

    function updateSelectedRolesInput() {
        const selected = [];
        $('#selected-roles option').each(function() {
            selected.push($(this).val());
        });
        $('#selected-roles-input').val(JSON.stringify(selected));
    }

    // Form submission handler
    $('#user-create-form').on('submit', function(e) {
        e.preventDefault();

        // Validate at least one role is selected
        if ($('#selected-roles option').length === 0) {
            alert('Please select at least one role for the user');
            return false;
        }

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Creating...'
        );

        // Generate password if auto-generate is checked
        if ($('#auto_generate_password').is(':checked')) {
            const generatedPassword = generatePassword();
            $('#password').val(generatedPassword);
            $('#password_confirmation').val(generatedPassword);

            // Submit the form - email will be sent from the backend
            submitForm();
        } else {
            // Submit the form with manually entered password
            submitForm();
        }
    });

    function generatePassword() {
        const length = 12;
        const lowercase = "abcdefghijklmnopqrstuvwxyz";
        const uppercase = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const numbers = "0123456789";
        const symbols = "!@#$%^&*()_+";

        // Ensure at least one character from each set
        let password = [
            lowercase.charAt(Math.floor(Math.random() * lowercase.length)),
            uppercase.charAt(Math.floor(Math.random() * uppercase.length)),
            numbers.charAt(Math.floor(Math.random() * numbers.length)),
            symbols.charAt(Math.floor(Math.random() * symbols.length))
        ];

        // Fill the rest with random characters
        const allChars = lowercase + uppercase + numbers + symbols;
        for (let i = password.length; i < length; i++) {
            password.push(allChars.charAt(Math.floor(Math.random() * allChars.length)));
        }

        // Shuffle the array
        return password.sort(() => Math.random() - 0.5).join('');
    }

    function submitForm() {
        // Update the selected roles input before submission
        updateSelectedRolesInput();

        // Submit the form
        document.getElementById('user-create-form').submit();
    }
});
</script>
@endsection