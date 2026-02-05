<form method="POST" action="/forgot-password/verify">
@csrf
<input type="text" name="otp" placeholder="Enter OTP">
<button>Verify</button>
</form>
