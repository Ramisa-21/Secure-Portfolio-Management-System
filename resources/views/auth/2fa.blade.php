<h2>2FA Verification</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('2fa.verify') }}">
    @csrf
    <input type="text" name="otp" placeholder="Enter OTP">
    <button type="submit">Verify</button>
</form>

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif