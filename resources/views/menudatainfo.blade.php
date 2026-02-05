  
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
      background-color: var(--beige);
      color: var(--brown);
      line-height: 1.6;
      padding-top: 30px;
      padding-bottom: 60px;
    }

    .main-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Detail Card */
    .detail-card {
      display: flex;
      gap: 40px;
      background: white;
      border-radius: 24px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      overflow: hidden;
      position: relative;
    }

    .detail-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .detail-image {
      flex: 0 0 45%;
      height: 500px;
      overflow: hidden;
    }

    .detail-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .detail-card:hover .detail-image img {
      transform: scale(1.05);
    }

    .detail-info {
      flex: 1;
      padding: 48px 40px;
    }

    .detail-info h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.4rem;
      font-weight: 700;
      margin-bottom: 16px;
      color: var(--brown);
    }

    .price {
      font-size: 2rem;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 16px;
    }

    .menu-rating-summary {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .rating-badge {
      background: var(--sand);
      color: var(--brown);
      padding: 6px 14px;
      border-radius: 50px;
      font-weight: 600;
      font-size: 15px;
    }

    .rating-count {
      color: var(--light-brown);
      font-size: 15px;
    }

    .rating-empty {
      color: var(--light-brown);
      font-style: italic;
    }

    .desc {
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 24px;
      color: var(--brown);
    }

    .sold {
      font-size: 16px;
      color: var(--light-brown);
      margin-bottom: 32px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-add-cart {
      background: var(--warm-beige);
      color: var(--brown);
      border: none;
      border-radius: 16px;
      padding: 16px 32px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 14px rgba(232, 213, 196, 0.35);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: 'Inter', sans-serif;
    }

    .btn-add-cart:hover {
      background: #d9bfa5;
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(232, 213, 196, 0.45);
    }

    /* Review Section */
    .review-section {
      margin-top: 48px;
      background: white;
      border-radius: 24px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      padding: 48px;
      position: relative;
    }

    .review-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .review-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 32px;
      color: var(--brown);
    }

    .alert-success,
    .alert-error {
      border-radius: 14px;
      padding: 14px 20px;
      margin-bottom: 24px;
      font-size: 15px;
      font-weight: 500;
    }

    .alert-success {
      background-color: #e6f4f1;
      color: #2d7d70;
    }

    .alert-error {
      background-color: #fde2dd;
      color: #a23b2a;
    }

    .review-form {
      background: var(--sand);
      padding: 24px;
      border-radius: 20px;
      margin-bottom: 32px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-weight: 600;
      margin-bottom: 10px;
      color: var(--brown);
      font-size: 15px;
    }

    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 14px 18px;
      border-radius: 14px;
      border: 1px solid #e9d7c7;
      background: white;
      color: var(--brown);
      font-family: 'Inter', sans-serif;
      font-size: 15px;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .btn-primary {
      background: var(--warm-beige);
      color: var(--brown);
      border: none;
      border-radius: 14px;
      padding: 12px 24px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .btn-primary:hover {
      background: #d9bfa5;
    }

    .cannot-review {
      background: #fde2dd;
      color: #a23b2a;
      padding: 14px;
      border-radius: 14px;
      margin-bottom: 32px;
    }

    .empty-review {
      text-align: center;
      color: var(--light-brown);
      font-style: italic;
      padding: 24px 0;
    }

    .review-card {
      background: var(--sand);
      padding: 24px;
      border-radius: 20px;
      margin-bottom: 24px;
    }

    .review-card strong {
      font-size: 16px;
      color: var(--brown);
    }

    .review-card .rating {
      color: var(--light-brown);
      font-size: 14px;
      margin-left: 12px;
    }

    .review-card p {
      margin: 12px 0;
      color: var(--brown);
      line-height: 1.6;
    }

    .review-card small {
      color: var(--light-brown);
      font-size: 14px;
    }

    /* Responsif */
    @media (max-width: 992px) {
      .detail-card {
        flex-direction: column;
      }
      .detail-image {
        flex: none;
        height: 400px;
      }
      .detail-info {
        padding: 32px 24px;
      }
    }

    @media (max-width: 576px) {
      .detail-image {
        height: 300px;
      }
      .detail-info h1 {
        font-size: 1.8rem;
      }
      .price {
        font-size: 1.6rem;
      }
      .review-section {
        padding: 32px 24px;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="detail-card">
    <div class="detail-image">
      <img src="<?= asset('storage/' . $menu->picture) ?>" alt="<?= htmlspecialchars($menu->menuname) ?>">
    </div>
    <div class="detail-info">
      <h1><?= htmlspecialchars($menu->menuname) ?></h1>
      <p class="price">Rp <?= number_format($menu->price, 0, ',', '.') ?></p>

      <p class="menu-rating-summary">
        <?php if ($totalReviews > 0) { ?>
          <span class="rating-badge">
            ⭐ <?= number_format($averageRating, 1) ?>/5
          </span>
          <span class="rating-count">(<?= $totalReviews ?> review)</span>
        <?php } else { ?>
          <span class="rating-empty">No ratings yet!</span>
        <?php } ?>
      </p>

      <p class="desc"><?= htmlspecialchars($menu->detail) ?></p>
      <p class="desc">Stock: <?= htmlspecialchars($menu->stock) ?></p>
      <p class="sold">🔥 Sold: <strong><?= $terjual ?></strong></p>

<?php if (session('levelid') == 2) { ?>
  <form action="/addcart" method="post" class="add-cart-form">
    @csrf

    <input type="hidden" name="menuid" value="<?= $menu->menuid ?>">
    <input type="hidden" name="menuname" value="<?= htmlspecialchars($menu->menuname) ?>">
    <input type="hidden" name="price" value="<?= $menu->price ?>">

    <!-- QTY -->
    <div class="form-group" style="max-width:180px; margin-bottom:20px;">
      <label for="qty">Quantity</label>
      <input
        type="number"
        name="qty"
        id="qty"
        value="1"
        min="1"
        max="<?= $menu->stock ?>"
        required
        style="
          width:100%;
          padding:14px 18px;
          border-radius:14px;
          border:1px solid #e9d7c7;
          font-size:16px;
        "
      >
      <small style="color:#9c8a7d;">
        Available Stock: <?= $menu->stock ?>
      </small>
    </div>

    <button type="submit" class="btn-add-cart">
      <i class="bi bi-cart-plus"></i> Add to Cart
    </button>
  </form>
<?php } ?>
    </div>
  </div>

  <div class="review-section">
    <h2>Customer Reviews</h2>

    <?php if (session('success')) { ?>
      <div class="alert-success"><?= htmlspecialchars(session('success')) ?></div>
    <?php } ?>

    <?php if (session('error')) { ?>
      <div class="alert-error"><?= htmlspecialchars(session('error')) ?></div>
    <?php } ?>

    <?php if (session('userid') && session('levelid') == 2) { ?>
      <?php if ($canReview && (!$userReview || $isEditing)) { ?>
        <form action="/menu/detail/<?= $menu->menuid ?>/review" method="post" class="review-form">
          @csrf
          <div class="form-group">
            <label for="rating">Rating</label>
            <select name="rating" id="rating" required>
              <?php for ($i = 5; $i >= 1; $i--) { ?>
                <option value="<?= $i ?>" <?= $userReview && $userReview->rating == $i ? 'selected' : '' ?>>
                  <?= $i ?> ⭐
                </option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="review">Review</label>
            <textarea name="review" id="review" rows="3" placeholder="Write your experience with this menu (optional)"><?= $userReview ? htmlspecialchars($userReview->review) : '' ?></textarea>
          </div>
          <button type="submit" class="btn-primary">
            <?= $userReview ? 'Update Review' : 'Save Review' ?>
          </button>
        </form>
      <?php } elseif ($canReview && $userReview && !$isEditing) { ?>
        <p class="cannot-review">
          You have already given a review for this menu.
          <a href="/menu/detail/<?= $menu->menuid ?>?edit=1" class="btn-link-edit">Edit Review</a>
        </p>
      <?php } else { ?>
        <p class="cannot-review">
          You have never ordered this menu so you cannot rate it.
        </p>
      <?php } ?>
    <?php } ?>

    <?php if (count($reviews) == 0) { ?>
      <p class="empty-review">No ratings yet!</p>
    <?php } ?>

    <?php foreach ($reviews as $r) { ?>
      <div class="review-card">
        <strong><?= htmlspecialchars($r->username) ?></strong>
        <span class="rating">⭐ <?= $r->rating ?>/5</span>
        <p><?= htmlspecialchars($r->comment) ?></p>
        <small><?= date('d M Y', strtotime($r->created_at)) ?></small>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>
