<style>
     .hero {
      background: linear-gradient(rgba(122, 94, 75, 0.65), rgba(122, 94, 75, 0.65)), 
                  url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600') center/cover no-repeat;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      padding: 0 20px;
      position: relative;
    }
</style>

<section class="hero">
  <div class="hero-content">
    <h1><?= $sys->systemname ?></h1>
    <p>Fresh • Tasty • Homemade — crafted with love for your perfect meal.</p>
    <a href="#menu" class="btn-hero"> <i class="bi bi-utensils"></i>Explore Our Menu</a>
  </div>
</section>

<section class="section" style="text-align: center; padding: 2rem 1rem;">
  <h2 class="section-title">Best Sellers</h2>

<div style="
  display: flex;
  justify-content: center;
  align-items: flex-end;
  gap: 1.5rem;
  position: relative;
  padding: 2rem 0;
  flex-wrap: wrap;
">

<?php foreach ($bestSeller as $index => $item) {
  $rank = $index + 1;

  if ($rank === 1) {
    // 🥇 RANK 1 — TENGAH
    $cardStyle = "
      width: 260px;
      height: 400px;
      order: 2;
      transform: scale(1.1);
      z-index: 3;
      background: #fff;
      border-radius: 16px;
      padding: 1.6rem;
      box-shadow: 0 10px 28px rgba(0,0,0,0.15);
    ";

    $badgeStyle = "
      position: absolute;
      top: -18px;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, #ae8625, #f7ef8a);
      color: #fff;
      font-weight: bold;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      z-index: 5;
    ";

  } elseif ($rank === 2) {
    // 🥈 RANK 2 — KIRI
    $cardStyle = "
      width: 250px;
      height: 370px;
      order: 1;
      background: #fff;
      border-radius: 14px;
      padding: 1.4rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    ";

    $badgeStyle = "
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      background: #797979;
      color: #fff;
      font-weight: bold;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    ";

  } else {
    // 🥉 RANK 3 — KANAN
    $cardStyle = "
      width: 250px;
      height: 370px;
      order: 3;
      background: #fff;
      border-radius: 14px;
      padding: 1.4rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    ";

    $badgeStyle = "
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      background: #ce8946;
      color: #fff;
      font-weight: bold;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    ";
  }
?>

      <div style="<?= $cardStyle ?> position: relative; transition: transform 0.3s ease; text-align: center;">
        <div style="<?= $badgeStyle ?>">#<?= $rank ?></div>
        <div style="margin-bottom: 1rem;">
          <img src="<?= asset('storage/' . $item->picture) ?>" 
               style="width: 100%; height: 160px; object-fit: cover; border-radius: 10px;"
               alt="<?= htmlspecialchars($item->menuname) ?>">
        </div>
        <div>
          <h3 style="font-size: 1.2rem; font-weight: 600; margin: 0.5rem 0; color: #555;"><?= htmlspecialchars($item->menuname) ?></h3>
          <p style="font-size: 0.95rem; color: #777; line-height: 1.4; margin: 0.4rem 0;"><?= htmlspecialchars($item->detail) ?></p>
          <div style="font-weight: bold; color: #e74c3c; font-size: 1.2rem; margin: 0.6rem 0;">
            Rp <?= number_format($item->price, 0, ',', '.') ?>
          </div>
          <small style="color: #e67e22; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;">
            🔥 Sold: <?= $item->total_sold ?> pcs
          </small>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<section class="section" id="menu">
<!--   <h2 class="section-title">Our Menu</h2>
 -->  <div class="menu-grid">
    <?php foreach ($menu as $key) { ?>
      <div class="menu-card">
        <div class="menu-img-wrapper">
          <img src="<?= asset('storage/' . $key->picture) ?>" class="menu-img" alt="<?= htmlspecialchars($key->menuname) ?>">
        </div>
        <div class="menu-body">
          <h3 class="menu-title"><?= htmlspecialchars($key->menuname) ?></h3>
          <p class="menu-desc"><?= htmlspecialchars($key->detail) ?></p>
          <div class="menu-price">Rp <?= number_format($key->price, 0, ',', '.') ?></div>
          <?php if (session('levelid') == 2) { ?>
            <form class="addcart-form" action="/addcart" method="post">
              @csrf
              <input type="hidden" name="menuid" value="<?= $key->menuid ?>">
              <input type="hidden" name="menuname" value="<?= htmlspecialchars($key->menuname) ?>">
              <input type="hidden" name="price" value="<?= $key->price ?>">
              <button type="submit" class="btn-add-cart">
                <i class="bi bi-cart-plus me-1"></i> Add to Cart
              </button>
            </form>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<section class="section" style="padding:2rem 1rem;">
  <h2 class="section-title">Sales Statistics</h2>

  <div style="max-width:900px;margin:0 auto;">
    <canvas id="salesChart" height="120"></canvas>

    <div style="margin-top:1.5rem; display:flex; gap:12px; justify-content:center;">
      <button type="button" class="btn-toggle btn-time active" data-type="daily">Daily</button>
      <button type="button" class="btn-toggle btn-time" data-type="monthly">Monthly</button>
      <button type="button" class="btn-toggle btn-time" data-type="yearly">Yearly</button>
    </div>

    <div style="margin-top:1rem; display:flex; gap:12px; justify-content:center;">
      <button type="button" class="btn-toggle btn-chart-type active" data-chart="bar">Bar</button>
      <button type="button" class="btn-toggle btn-chart-type" data-chart="line">Line</button>
      <button type="button" class="btn-toggle btn-chart-type" data-chart="pie">Pie</button>
    </div>
  </div>
</section>




<script>
  //reload();
  updateCartUI();
</script>
@stack('scripts')