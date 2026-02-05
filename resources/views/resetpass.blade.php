
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap');

    :root {
      --beige: #fdf9f5;
      --warm-beige: #e8d5c4;
      --brown: #7a5e4b;
      --light-brown: #9c8a7d;
      --sand: #f8f4f0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--beige);
      color: var(--brown);
      line-height: 1.6;
      padding-top: 80px;
      padding-bottom: 60px;
    }

    .main-container {
      max-width: 520px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .forgot-card {
      background: white;
      border-radius: 24px;
      padding: 48px 40px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      position: relative;
      overflow: hidden;
    }

    .forgot-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .form-title {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--brown);
      text-align: center;
      margin-bottom: 16px;
      letter-spacing: -0.5px;
    }

    .form-subtitle {
      text-align: center;
      color: var(--light-brown);
      font-size: 16px;
      margin-bottom: 32px;
    }

    .input-group {
      margin-bottom: 24px;
    }

    .input-label {
      display: block;
      font-size: 15px;
      font-weight: 600;
      color: var(--brown);
      margin-bottom: 10px;
    }

    .form-input {
      width: 100%;
      padding: 16px 20px;
      font-size: 16px;
      font-family: 'Inter', sans-serif;
      background: var(--sand);
      border: 1px solid #e9d7c7;
      border-radius: 16px;
      color: var(--brown);
      transition: all 0.25s ease;
    }

    .form-input:focus {
      outline: none;
      border-color: var(--warm-beige);
      background: white;
      box-shadow: 0 0 0 3px rgba(217, 191, 165, 0.25);
    }

    .btn-submit {
      width: 100%;
      padding: 16px;
      font-size: 18px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      color: var(--brown);
      background: var(--warm-beige);
      border: none;
      border-radius: 16px;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 14px rgba(232, 213, 196, 0.35);
      letter-spacing: 0.5px;
    }

    .btn-submit:hover {
      background: #d9bfa5;
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(232, 213, 196, 0.45);
    }

    .alert-message {
      margin-top: 20px;
      padding: 14px 20px;
      border-radius: 14px;
      font-weight: 500;
      text-align: center;
    }

    .alert-error {
      background: #fde2dd;
      color: #a23b2a;
    }

    .alert-success {
      background: #e6f4f1;
      color: #2d7d70;
    }

    ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    @media (max-width: 576px) {
      .forgot-card {
        padding: 36px 24px;
      }
      .form-title {
        font-size: 24px;
      }
    }
  </style>

<div class="main-container">
  <div class="forgot-card">
    <h1 class="form-title">Reset Password</h1>
    <p class="form-subtitle">Enter your new password</p>

    <form action="/resetpassword" method="post">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="input-group">
        <label class="input-label">New Password</label>
        <input type="password" name="password" class="form-input" required minlength="6">
      </div>

      <div class="input-group">
        <label class="input-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-input" required minlength="6">
      </div>

      <button type="submit" class="btn-submit">Reset Password</button>
    </form>

    @if($errors->any())
        <div class="alert-message alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
      <div class="alert-message alert-error">
        {{ session('error') }}
      </div>
    @endif
  </div>
</div>

</body>
</html>
