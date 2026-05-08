<h2>Admin 2FA Verification</h2>

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('admin.2fa.verify') }}">
    @csrf
    <input type="text" name="otp" placeholder="Enter OTP">
    <button type="submit">Verify</button>
</form>