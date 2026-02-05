<style>
  .link{
    text-decoration: none;
    color: #7a5e4b;
  }
</style>


<div class="body2">
  <div class="login-wrapper">
    <div class="login-card">

      <img src="<?= asset('storage/' . $sys->systemlogo) ?>" alt="Chick Chi" class="logo" onerror="this.style.display='none'">

      <h1 class="login-title">Welcome Back</h1>

<form action="/logindata" method="post">
@csrf

<div class="input-group">
  <label>Username</label>
  <input type="text" name="u" class="input-field" required>
</div>

<div class="input-group">
  <label>Password</label>
  <input type="password" name="p" class="input-field" required>
</div>

{{-- CAPTCHA OFFLINE --}}
@if($showCaptcha && config('captcha_mode.mode') === 'offline')

  @if(session('captcha_type') === 'math')
  <div class="input-group">
    <label>What is {{ $a }} + {{ $b }} ?</label>
    <input type="text" name="captcha" class="input-field" required>
  </div>
  @endif

  @if(session('captcha_type') === 'image')
  <div class="input-group">
    <img id="captcha-img" src="{{ route('captcha','default') }}">
    <a href="javascript:void(0)"
       onclick="document.getElementById('captcha-img').src='{{ route('captcha','default') }}?'+Math.random()" class="link">
       Refresh captcha
    </a>
    <input type="text" name="captcha" class="input-field" required>
  </div>
  @endif

@endif

{{-- CAPTCHA ONLINE --}}
@if($showCaptcha && config('captcha_mode.mode') === 'online')
<div class="input-group">
  <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif

<a href="/forgetpassword" class="link">Forget Password</a>

<button class="btn-login" type="submit">Log In</button>
</form>


      <script>
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('lat').value = position.coords.latitude;
                document.getElementById('long').value = position.coords.longitude;
            });
        }
      </script>

      <div class="divider1">
        <span>or continue with</span>
      </div>

      <p class="signup-link">
        Don’t have an account? 
        <a href="/register">Register</a>
      </p>
    </div>
  </div>
</div>


<div class="modal fade" id="login" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content custom-modal-content">
      <div class="modal-body custom-modal-body">
        {{ session('error') }}
      </div>
      <button class="btn custom-btn-close" data-bs-dismiss="modal">Ok</button>
    </div>
  </div>
</div>

@if(session('error'))
<script>
  LoginError();
</script>
@endif

@stack('scripts')