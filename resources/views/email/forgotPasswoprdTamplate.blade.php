<div>
    Hello {{ $name}},

    <p>You have requested to reset your password. Please click the link below to reset your password:</p>
    <p><a href="{{ route('resetPassword', ['token' => $token]) }}">Reset Password</a></p>
</div>

<p>If you did not request a password reset, please ignore this email.</p>

<p>Thank you,</p>
<p>Your Company Name</p>