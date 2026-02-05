<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Check Your Email</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

    .email-card {
      background: white;
      border-radius: 24px;
      padding: 48px 40px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .email-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .email-icon {
      font-size: 48px;
      color: var(--warm-beige);
      margin-bottom: 24px;
    }

    .email-title {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 20px;
      letter-spacing: -0.5px;
    }

    .email-text {
      font-size: 16px;
      color: var(--brown);
      margin-bottom: 24px;
      line-height: 1.7;
    }

    .email-text b {
      font-weight: 600;
      color: var(--brown);
    }

    .divider {
      height: 1px;
      background: #f0e8e0;
      margin: 32px 0;
    }

    .resend-text {
      font-size: 15px;
      color: var(--light-brown);
      margin-bottom: 16px;
    }

    .resend-form {
      display: inline-block;
    }

    .resend-btn {
      background: none;
      border: none;
      color: var(--warm-beige);
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      padding: 6px 12px;
      border-radius: 8px;
    }

    .resend-btn:hover {
      background: var(--sand);
      transform: translateY(-2px);
    }

    @media (max-width: 576px) {
      .email-card {
        padding: 36px 24px;
      }
      .email-title {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="email-card">
    <div class="email-icon">
      <i class="bi bi-envelope"></i>
    </div>
    <h1 class="email-title">Check Your Mailbox</h1>
    
    <p class="email-text">
      We have sent <b>Activation Link</b> to your email.
    </p>
    <p class="email-text">
      Please click the link below to activate your account. After activation, You'll be directed to the login page automaticaly
    </p>

    <div class="divider"></div>

    <p class="resend-text">
      Didn't receive the email?
    </p>
    
    <form action="/resend-activation" method="POST" class="resend-form">
      @csrf
      <input type="hidden" name="email" value="{{ session('register_email') }}">
      <button type="submit" class="resend-btn">
        Resend the activation email
      </button>
    </form>
  </div>
</div>

</body>
</html>