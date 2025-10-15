@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">

                <div class="card-body">
                    <h1>{{ __('Reset Password') }}</h1>
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="row mb-3">
                            <label for="email" class="col-md-3 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-9">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-3 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-9">
                                <div class="password-group">
                                    <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text eye-slash">
                                        <i class="fa fa-eye-slash" style="display: none;"></i>
                                        <i class="fa fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                                <span class="help-block">At least 8 characters and include at least one lowercase letter, one uppercase letter, one number, and one symbol.</span>
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Reset Password') }}
                                </button>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="javascript:void(0);" class="btn btn-secondary random-password">Random Password</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
document.addEventListener("DOMContentLoaded", () => {
    function generateRandomPassword() {
        var length = 12;
        var number = '0123456789';
        var lowercase = 'abcdefghijklmnopqrstuvwxyz';
        var uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        // var symbols = '!@#$%^&*()_+[]{}|;:,.<>?';
        var symbols = '@$!%*?&';
        var allCharacters = number + lowercase + uppercase + symbols;
        
        var password = '';
        
        // Ensure at least one number
        password += number.charAt(Math.floor(Math.random() * number.length));

        // Ensure at least one lowercase letter
        password += lowercase.charAt(Math.floor(Math.random() * lowercase.length));
        
        // Ensure at least one uppercase letter
        password += uppercase.charAt(Math.floor(Math.random() * uppercase.length));
        
        // Ensure at least one symbol
        password += symbols.charAt(Math.floor(Math.random() * symbols.length));
        
        // Fill the rest of the password length with random characters
        for (var i = password.length; i < length; i++) {
            password += allCharacters.charAt(Math.floor(Math.random() * allCharacters.length));
        }
        
        // Shuffle the password to ensure randomness
        password = password.split('').sort(function() { return 0.5 - Math.random() }).join('');
        
        return password;
    }

    $('.random-password').click(function(){
        $("input[name=password]").prop('type', 'text');
        $('.fa-eye').hide();
        $('.fa-eye-slash').show();
        var randomPassword = generateRandomPassword();
        $("input[name=password]").val(randomPassword);
        $("input[name=password_confirmation]").val(randomPassword);
    });
    $('.fa-eye').click(function(){
        $(this).hide();
        $('.fa-eye-slash').show();
        $("input[name=password]").prop('type', 'text');
    });
    $('.fa-eye-slash').click(function(){
        $(this).hide();
        $('.fa-eye').show();
        $("input[name=password]").prop('type', 'password');
    });
});
</script>
@endsection