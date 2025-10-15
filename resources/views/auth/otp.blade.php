@extends('layouts.admin')

@section('css')
    <style>
        #resendOtp {
            position: relative;
            padding-right: 90px; /* Adjust padding to ensure enough space for the timer */
        }
        #timer {
            position: absolute;
            right: 15px; /* Space from right edge of the button */
            top: 50%;
            transform: translateY(-50%);
            font-weight: bold;
            color: #FFFFFF; /* Change color if needed for visibility */
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card-body">
                    <form method="POST" action="{{ route('verify-otp') }}">
                        @csrf
                        <div class="card p-4">
                            <div class="card-body">
                                <h1>{{ __('Verify OTP') }}</h1>
                                <p class="text-muted">Enter the OTP sent to your email</p>
                                <div class="input-group mb-3" id="otp-input">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="icon-lock"></i>
                                        </span>
                                    </div>
                                    <input id="otp" type="text"
                                           class="form-control{{ $errors->has('otp') ? ' is-invalid' : '' }}" name="otp"
                                           required autofocus>
                                    @if ($errors->has('otp'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('otp') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <button class="btn btn-primary px-4"
                                                type="submit">{{ __('Verify OTP') }}</button>
                                    </div>
                                    <div class="col-6 text-end">
                                        <button id="resendOtp" class="btn btn-secondary px-4" type="button" disabled>
                                            {{ __('Resend OTP') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="otpExpiry" value="{{ $otpExpiry }}">
@endsection

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            var $resendButton = $('#resendOtp');
            var $successMessage = $('<span id="successMessage" class="text-success" style="display: none; width: 100%; font-size: 80%; font-weight: bold" role="alert"></span>');
            $('#otp-input').append($successMessage); // Append the success message element to the card body

            // Function to update the button timer text
            function updateButtonTimer(duration) {
                var minutes = ('0' + Math.floor(duration / 60)).slice(-2);
                var seconds = ('0' + duration % 60).slice(-2);
                var text = '{{ __('Resend after') }} ' + minutes + ':' + seconds;

                if (duration <= 0) {
                    $resendButton.prop('disabled', false).text('{{ __('Resend OTP') }}');
                    $successMessage.fadeOut(); // Ensure that the message fades out when the timer ends
                } else {
                    $resendButton.prop('disabled', true).text(text);
                }
            }

            // Calculate the initial timer duration and update
            var otpExpiry = $('#otpExpiry').val();
            var expiryTime = otpExpiry ? new Date(otpExpiry.replace(/-/g, '/')).getTime() : 0;
            var timer = Math.max(Math.floor((expiryTime - Date.now()) / 1000), 0);

            // Countdown function
            var timerInterval = setInterval(function () {
                updateButtonTimer(timer);
                if (timer-- <= 0) clearInterval(timerInterval);
            }, 1000);

            // Function to show the success message saying OTP has been resent
            function showSuccessMessage(message) {
                $successMessage.text(message).fadeIn().delay(3000).fadeOut();
            }

            // AJAX call for resending OTP
            function resendOtp() {
                $.ajax({
                    url: "{{ route('resend-otp') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    beforeSend: function() {
                        $resendButton.prop('disabled', true).text('Sending...');
                    },
                    success: function(response) {
                        // Show success message, reset timer based on new expiry time
                        showSuccessMessage('OTP has been resent. Please check your email.');
                        timer = Math.floor((new Date(response.new_otp_expiry).getTime() - Date.now()) / 1000);
                        clearInterval(timerInterval); // Clear existing interval before setting a new one
                        timerInterval = setInterval(function () {
                            updateButtonTimer(timer);
                            if (timer-- <= 0) clearInterval(timerInterval);
                        }, 1000);
                    },
                    error: function(xhr) {
                        var errorMsg = xhr.responseJSON?.message || 'Error: Unable to resend OTP. Please try again later.';
                        showSuccessMessage(errorMsg, false);
                    },
                    complete: function() {
                        if (timer <= 0) $resendButton.prop('disabled', false); // Only re-enable button if timer has expired
                    }
                });
            }

            // Attach the click event to resend button
            $resendButton.click(function() {
                if (!$resendButton.is(':disabled')) {
                    resendOtp();
                }
            });
        });
    </script>
@endsection

