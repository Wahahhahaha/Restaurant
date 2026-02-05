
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
      padding-top: 30px;
      padding-bottom: 60px;
    }

    .main-container {
      max-width: 720px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Tombol Kembali */
    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: var(--brown);
      text-decoration: none;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 16px;
      background: var(--sand);
      transition: all 0.25s ease;
      width: fit-content;
      margin-bottom: 28px;
    }

    .btn-back:hover {
      background: var(--warm-beige);
      color: white;
      transform: translateX(-4px);
      box-shadow: 0 4px 10px rgba(232, 213, 196, 0.3);
    }

    /* Form Card */
    .settings-card {
      background: white;
      border-radius: 24px;
      padding: 48px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      position: relative;
      overflow: hidden;
    }

    .settings-card::before {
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
      font-size: 26px;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 36px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 28px;
    }

    .form-label {
      display: block;
      font-size: 15px;
      font-weight: 600;
      color: var(--brown);
      margin-bottom: 10px;
    }

    .form-input,
    .form-file {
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

    .form-input:focus,
    .form-file:focus {
      outline: none;
      border-color: var(--warm-beige);
      background: white;
      box-shadow: 0 0 0 3px rgba(217, 191, 165, 0.25);
    }

    /* Current Logo */
    .current-logo {
      margin-top: 8px;
    }

    .current-logo img {
      height: 80px;
      object-fit: contain;
      border: 1px solid #e9d7c7;
      border-radius: 12px;
      padding: 8px;
      background: white;
    }

    .current-logo-label {
      font-size: 14px;
      color: var(--light-brown);
      margin-top: 8px;
    }

    /* Submit Button */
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

    @media (max-width: 576px) {
      .settings-card {
        padding: 36px 24px;
      }
      .form-title {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <a href="/menu" class="btn-back">
    <i class="bi bi-arrow-left"></i> Back to Menu
  </a>

  <div class="settings-card">
    <h1 class="form-title">Website Settings</h1>

    <form action="/websiteupdate" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="systemid" value="{{ $sys->systemid }}">

      <!-- Website Name -->
      <div class="form-group">
        <label class="form-label">Website Name</label>
        <input type="text" name="name" class="form-input" value="{{ $sys->systemname }}" required>
      </div>

      <!-- Website Logo -->
      <div class="form-group">
        <label class="form-label">Website Logo</label>
        <input type="file" name="logo" class="form-file" accept="image/*">
        <div class="current-logo">
          <img src="<?= asset('storage/' . $sys->systemlogo) ?>" alt="Current Logo">
          <div class="current-logo-label">Current logo</div>
        </div>
      </div>

      <!-- Website Address -->
      <div class="form-group">
        <label class="form-label">Website Address</label>
        <input type="text" name="address" class="form-input" value="{{ $sys->systemaddress }}" required>
      </div>

      <!-- Website Manager -->
      <div class="form-group">
        <label class="form-label">Website Manager</label>
        <input type="text" name="manager" class="form-input" value="{{ $sys->manager }}" required>
      </div>

      <!-- Website Contact -->
      <div class="form-group">
        <label class="form-label">Website Contact</label>
        <input type="text" name="contact" class="form-input" value="{{ $sys->systemcontact }}" required>
      </div>

      <!-- Submit Button -->
      <div class="form-group">
        <button type="submit" class="btn-submit">Save Settings</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>