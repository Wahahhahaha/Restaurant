<title>Restore — Resto Admin</title>

<style>
  .hero-restore {
    background: linear-gradient(rgba(122, 94, 75, 0.85), rgba(122, 94, 75, 0.85)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200') center/cover no-repeat;
    height: 40vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    padding: 0 20px;
  }

  .hero-restore h1 {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
  }

  .hero-restore p {
    font-size: 1rem;
    opacity: 0.9;
  }

  .restore-container {
    max-width: 1200px;
    margin: -40px auto 60px;
    padding: 0 20px;
  }

  .card-restore {
    background: #fff;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(122, 94, 75, 0.1);
    margin-bottom: 32px;
  }

  .card-restore-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
  }

  .card-restore-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--brown);
  }

  .card-restore-subtitle {
    font-size: 0.9rem;
    color: #8b6b45;
  }

  .restore-table-wrapper {
    width: 100%;
    overflow-x: auto;
  }

  .restore-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
  }

  .restore-table th,
  .restore-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #f0e6d2;
    white-space: nowrap;
  }

  .restore-table th {
    text-align: left;
    background: #fdf9f5;
    font-weight: 600;
    color: #7a5e4b;
  }

  .restore-table tbody tr:nth-child(even) {
    background: #fdfaf6;
  }

  .badge-empty {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    background: #fdf3ec;
    color: #b9825a;
    font-size: 0.85rem;
  }

  .btn-restore,
  .btn-delete-permanent {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    font-size: 0.85rem;
    border-radius: 999px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  .btn-restore {
    background: #e8d5c4;
    color: #7a5e4b;
    margin-right: 6px;
  }

  .btn-restore:hover {
    background: #d9bfa5;
    transform: translateY(-1px);
  }

  .btn-delete-permanent {
    background: #fdf0eb;
    color: #b84a3a;
  }

  .btn-delete-permanent:hover {
    background: #f6d6cd;
    transform: translateY(-1px);
  }

  @media (max-width: 768px) {
    .hero-restore {
      height: 32vh;
    }

    .hero-restore h1 {
      font-size: 2.2rem;
    }
  }
</style>

<div class="hero-restore">
  <div>
    <h1>Recycle Bin</h1>
    <p>Manage Data</p>
  </div>
</div>

<div class="restore-container">
  <div style="margin-bottom: 24px; display: flex; gap: 12px;">
    <a href="?type=menu" class="btn-restore" style="text-decoration: none; font-size: 1rem; padding: 10px 20px; <?= $type == 'menu' ? 'background:#b9825a; color:white;' : 'background:#fff; color:#7a5e4b; box-shadow: 0 4px 12px rgba(122, 94, 75, 0.1);' ?>">Menu</a>
    <a href="?type=promotion" class="btn-restore" style="text-decoration: none; font-size: 1rem; padding: 10px 20px; <?= $type == 'promotion' ? 'background:#b9825a; color:white;' : 'background:#fff; color:#7a5e4b; box-shadow: 0 4px 12px rgba(122, 94, 75, 0.1);' ?>">Promotion</a>
    <a href="?type=user" class="btn-restore" style="text-decoration: none; font-size: 1rem; padding: 10px 20px; <?= $type == 'user' ? 'background:#b9825a; color:white;' : 'background:#fff; color:#7a5e4b; box-shadow: 0 4px 12px rgba(122, 94, 75, 0.1);' ?>">User</a>
    <a href="?type=history" class="btn-restore" style="text-decoration: none; font-size: 1rem; padding: 10px 20px; <?= $type == 'history' ? 'background:#b9825a; color:white;' : 'background:#fff; color:#7a5e4b; box-shadow: 0 4px 12px rgba(122, 94, 75, 0.1);' ?>">History Log</a>
  </div>

  <?php if ($type == 'menu'): ?>
  <div class="card-restore">
    <div class="card-restore-header">
      <div>
        <div class="card-restore-title">Menu</div>
        <div class="card-restore-subtitle">Menu List</div>
      </div>
    </div>

    <div class="restore-table-wrapper">
      <?php if (count($deletedMenus) === 0) { ?>
        <span class="badge-empty">There is no deleted menu.</span>
      <?php } else { ?>
        <table class="restore-table">
          <thead>
            <tr>
              <th>Menu Name</th>
              <th>Price</th>
              <th>Deleted By</th>
              <th>Created At</th>
              <th>Updated At</th>
              <th>Deleted At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($deletedMenus as $menu) { ?>
              <tr>
                <td><?= $menu->menuname ?></td>
                <td>Rp <?= number_format($menu->price ?? 0, 0, ',', '.') ?></td>
                <td>
                  <?php if ($menu->deleter_name): ?>
                    <span class="badge-empty" style="padding: 4px 8px; font-size: 12px;"><?= htmlspecialchars($menu->deleter_name) ?></span>
                  <?php else: ?>
                    <span style="color: #999;">-</span>
                  <?php endif; ?>
                </td>
                <td><?= $menu->created_at ? date('d M Y H:i', strtotime($menu->created_at)) : '-' ?></td>
                <td><?= $menu->updated_at ? date('d M Y H:i', strtotime($menu->updated_at)) : '-' ?></td>
                <td><?= $menu->deleted_at ? date('d M Y H:i', strtotime($menu->deleted_at)) : '-' ?></td>
                <td>
                  <a href="/restore/menu/<?= $menu->menuid ?>" class="btn-restore">Restore</a>
                  <a href="/restore/menu/<?= $menu->menuid ?>/delete" class="btn-delete-permanent" onclick="return confirm('Permanently delete this menu?')">Delete</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php } ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($type == 'promotion'): ?>
  <div class="card-restore">
    <div class="card-restore-header">
      <div>
        <div class="card-restore-title">Promotion</div>
        <div class="card-restore-subtitle">Promotion List</div>
      </div>
    </div>

    <div class="restore-table-wrapper">
      <?php if (count($deletedPromotions) === 0) { ?>
        <span class="badge-empty">There is no deleted promotion.</span>
      <?php } else { ?>
        <table class="restore-table">
          <thead>
            <tr>
              <th>Promotion Name</th>
              <th>Deleted By</th>
              <th>Created At</th>
              <th>Updated At</th>
              <th>Deleted At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($deletedPromotions as $promo) { ?>
              <tr>
                <td><?= $promo->promotionname ?></td>
                <td>
                  <?php if ($promo->deleter_name): ?>
                    <span class="badge-empty" style="padding: 4px 8px; font-size: 12px;"><?= htmlspecialchars($promo->deleter_name) ?></span>
                  <?php else: ?>
                    <span style="color: #999;">-</span>
                  <?php endif; ?>
                </td>
                <td><?= $promo->created_at ? date('d M Y H:i', strtotime($promo->created_at)) : '-' ?></td>
                <td><?= $promo->updated_at ? date('d M Y H:i', strtotime($promo->updated_at)) : '-' ?></td>
                <td><?= $promo->deleted_at ? date('d M Y H:i', strtotime($promo->deleted_at)) : '-' ?></td>
                <td>
                  <a href="/restore/promotion/<?= urlencode($promo->promotionname) ?>" class="btn-restore">Restore</a>
                  <a href="/restore/promotion/<?= urlencode($promo->promotionname) ?>/delete" class="btn-delete-permanent" onclick="return confirm('Permanently delete this promotion?')">Delete</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php } ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($type == 'user'): ?>
  <div class="card-restore">
    <div class="card-restore-header">
      <div>
        <div class="card-restore-title">User</div>
        <div class="card-restore-subtitle">User List</div>
      </div>
    </div>

    <div class="restore-table-wrapper">
      <?php if (count($deletedUsers) === 0) { ?>
        <span class="badge-empty">There is no deleted user.</span>
      <?php } else { ?>
        <table class="restore-table">
          <thead>
            <tr>
              <th>Username</th>
              <th>Email</th>
              <th>Role ID</th>
              <th>Deleted At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($deletedUsers as $user) { ?>
              <tr>
                <td><?= htmlspecialchars($user->username) ?></td>
                <td><?= htmlspecialchars($user->email ?? '-') ?></td>
                <td><?= htmlspecialchars($user->roleid ?? '-') ?></td>
                <td><?= $user->deleted_at ? date('d M Y H:i', strtotime($user->deleted_at)) : '-' ?></td>
                <td>
                  <a href="/restore/user/<?= $user->userid ?>" class="btn-restore">Restore</a>
                  <a href="/restore/user/<?= $user->userid ?>/delete" class="btn-delete-permanent" onclick="return confirm('Permanently delete this user? Related buyer/employer data will also be deleted.')">Delete</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php } ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($type == 'history'): ?>
  <div class="card-restore">
    <div class="card-restore-header">
      <div>
        <div class="card-restore-title">History Log</div>
        <div class="card-restore-subtitle">Permanently Deleted Data</div>
      </div>
    </div>

    <div class="restore-table-wrapper">
      <?php if (count($historyLogs) === 0) { ?>
        <span class="badge-empty">No history logs found.</span>
      <?php } else { ?>
        <table class="restore-table">
          <thead>
            <tr>
              <th>Description</th>
              <th>Type</th>
              <th>Deleted By</th>
              <th>Deleted At</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($historyLogs as $log) { ?>
              <tr>
                <td><?= htmlspecialchars($log->description) ?></td>
                <td>
                    <?php 
                        $props = $log->properties;
                        // Handle collection or array properties
                        if (is_object($props) && method_exists($props, 'toArray')) {
                            $props = $props->toArray();
                        }
                        echo isset($props['type']) ? ucfirst($props['type']) : '-';
                    ?>
                </td>
                <td>
                    <?php 
                        if ($log->causer) {
                            echo htmlspecialchars($log->causer->username);
                        } else {
                            echo isset($props['deleted_by_user']) ? htmlspecialchars($props['deleted_by_user']) : 'System/Unknown';
                        }
                    ?>
                </td>
                <td><?= $log->created_at ? date('d M Y H:i', strtotime($log->created_at)) : '-' ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php } ?>
    </div>
  </div>
  <?php endif; ?>
</div>
