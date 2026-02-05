<title>Register</title>

<div class="auth-wrapper">
  <div class="register-card-container">
    <div class="register-card">
      
      <div class="text-center mb-4">
        <div class="mb-2">
          <span class="fs-2"><img src="<?= asset('storage/' . $sys->systemlogo) ?>" height="75" alt="Chick Chi"></span>
        </div>
        <h4 class="fw-bold">Register</h4>
      </div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif


      <form action="/registerdata" method="post" class="was-validated">
        @csrf

        <div class="mb-3">
          <input type="text" class="form-control form-control-lg" name="Username" placeholder="Username" required>
        </div>

        <div class="mb-3">
          <input type="email" class="form-control form-control-lg" name="Email" placeholder="Email" required>
        </div>

        <div class="mb-3">
          <input type="password" class="form-control form-control-lg" name="p" placeholder="Password" required>
        </div>

        <div class="mb-3">
          <input type="text" class="form-control form-control-lg" name="t" placeholder="Phone number" required>
        </div>

        @if(config('captcha_mode.mode') === 'offline' && in_array('register', config('captcha_mode.enabled_on', [])))
          {{-- CAPTCHA MATEMATIKA --}}
          @if(session('captcha_type_register') === 'math')
          <div class="mb-3">
            <label class="form-label">What is {{ $a }} + {{ $b }} ?</label>
            <input type="text" class="form-control form-control-lg" name="captcha" placeholder="Answer" required>
            @error('captcha')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>
          @endif

          {{-- CAPTCHA GAMBAR --}}
          @if(session('captcha_type_register') === 'image')
          <div class="mb-3">
            <img src="{{ route('captcha', 'default') }}" alt="captcha" style="margin-bottom:8px">
            <a href="javascript:void(0)" onclick="document.querySelector('img[alt=captcha]').src='{{ captcha_src() }}?'+Math.random()" style="font-size:12px; color:#666; display:block; margin-bottom:8px;">Refresh captcha</a>
            <input type="text" class="form-control form-control-lg" name="captcha" placeholder="Enter captcha" required>
            @error('captcha')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>
          @endif
        @endif

        @if(config('captcha_mode.mode') === 'online' && in_array('register', config('captcha_mode.enabled_on', [])))
        <div class="mb-3">
          <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
          @error('g-recaptcha-response')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endif

        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="long" id="long">

        <div class="d-grid">
          <button type="submit" class="btn btn-dark btn-lg fw-medium rounded-2 py-2">
            Register
          </button>
        </div>
      </form>

      <script>
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('lat').value = position.coords.latitude;
                document.getElementById('long').value = position.coords.longitude;
            });
        }
      </script>

      <div class="text-center mt-4 pt-3 border-top">
        <p class="mb-0">
          Have an account? 
          <a href="/login" class="fw-medium">
            Login
          </a>
        </p>
      </div>
    </div>
  </div>
</div>
