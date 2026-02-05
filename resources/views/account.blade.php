<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
      max-width: 600px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Account Section */
    .account-section {
      background: white;
      border-radius: 24px;
      padding: 32px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.1);
      text-align: center;
      position: relative;
      overflow: hidden;
      margin-bottom: 24px;
    }

    .account-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .account-title {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 20px;
    }

    .account-info {
      font-size: 17px;
      color: var(--brown);
      line-height: 1.6;
      margin-bottom: 24px;
    }

    .edit-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      background: var(--warm-beige);
      color: var(--brown);
      text-decoration: none;
      border-radius: 16px;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(232, 213, 196, 0.3);
    }

    .edit-btn:hover {
      background: #d9bfa5;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 213, 196, 0.4);
    }

    /* Bottom Section */
    .bottom-section {
      display: flex;
      gap: 20px;
    }

    .box {
      flex: 1;
      background: white;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 8px 25px rgba(122, 94, 75, 0.08);
      text-align: center;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .box:hover {
        transform: translateY(-5px);
    }

    .box-title {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 16px;
    }

    .box-value {
      font-size: 22px;
      font-weight: 700;
      color: var(--brown);
    }

    .voucher-empty {
      font-style: italic;
      color: var(--light-brown);
      font-size: 16px;
    }

    /* Modal Styles Customization */
    .modal-content {
        border-radius: 20px;
        border: none;
    }
    .modal-header {
        background-color: var(--sand);
        border-bottom: none;
        border-radius: 20px 20px 0 0;
    }
    .modal-title {
        font-family: 'Playfair Display', serif;
        color: var(--brown);
        font-weight: 700;
    }
    .point-earn {
        color: #198754;
        font-weight: 600;
    }
    .point-use {
        color: #dc3545;
        font-weight: 600;
    }
    .voucher-card {
        border: 1px solid var(--warm-beige);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
        background-color: var(--sand);
    }
    .voucher-name {
        font-weight: 700;
        color: var(--brown);
    }
    .voucher-desc {
        font-size: 0.9rem;
        color: var(--light-brown);
    }

    @media (max-width: 576px) {
      .bottom-section {
        flex-direction: column;
      }
      .account-section {
        padding: 28px 24px;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <!-- Bagian Account -->
  <div class="account-section">
    <h2 class="account-title">Account</h2>
    <div class="account-info">
      <?= htmlspecialchars($data->username) ?><br>
      <?= htmlspecialchars($data->email) ?>
    </div>
    <a href="/profile" class="edit-btn">
      <i class="bi bi-pencil-square"></i> Edit Profile
    </a>
  </div>

  <!-- Bagian Point & Voucher -->
  <div class="bottom-section">
    <div class="box" data-bs-toggle="modal" data-bs-target="#pointHistoryModal">
      <h3 class="box-title">Point</h3>
      <p class="box-value"><?= $data->points ?></p>
      <small style="color: var(--light-brown); font-size: 12px;">Click to view history</small>
    </div>
    <div class="box" data-bs-toggle="modal" data-bs-target="#voucherModal">
      <h3 class="box-title">Voucher</h3>
      <?php if ($voucherCount > 0): ?>
        <p class="box-value"><?= $voucherCount ?></p>
      <?php else: ?>
        <p class="voucher-empty">No Vouchers Yet</p>
      <?php endif; ?>
      <small style="color: var(--light-brown); font-size: 12px;">Click to view vouchers</small>
    </div>
  </div>
</div>

<!-- Point History Modal -->
<div class="modal fade" id="pointHistoryModal" tabindex="-1" aria-labelledby="pointHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pointHistoryModalLabel">Point History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if(count($pointHistory) > 0): ?>
            <div class="list-group list-group-flush">
                <?php foreach($pointHistory as $history): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold"><?= $history->type == 'EARN' ? 'Points Earned' : 'Points Spent' ?></div>
                            <small class="text-muted"><?= date('d M Y H:i', strtotime($history->created_at)) ?></small>
                        </div>
                        <span class="<?= $history->type == 'EARN' ? 'point-earn' : 'point-use' ?>">
                            <?= $history->type == 'EARN' ? '+' : '-' ?><?= $history->point ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-muted my-3">No point history yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Voucher Modal -->
<div class="modal fade" id="voucherModal" tabindex="-1" aria-labelledby="voucherModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="voucherModalLabel">My Vouchers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if(count($activeVouchers) > 0): ?>
            <?php foreach($activeVouchers as $voucher): ?>
                <div class="voucher-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="voucher-name"><?= htmlspecialchars($voucher->name ?? $voucher->code) ?></div>
                            <div class="voucher-desc">
                                <?= htmlspecialchars($voucher->description ?? 
                                    ($voucher->type == 'AMOUNT' 
                                        ? 'Discount Rp ' . number_format($voucher->value, 0, ',', '.') 
                                        : 'Discount ' . $voucher->value . '%')) 
                                ?>
                            </div>
                            <small class="text-muted">Min. Purchase: <?= number_format($voucher->min_transaction) ?></small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success">Active</span>
                            <div class="mt-1 small text-muted">Exp: <?= $voucher->end_date ? date('d M Y', strtotime($voucher->end_date)) : 'Forever' ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted my-3">You do not have any active vouchers at this time.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>