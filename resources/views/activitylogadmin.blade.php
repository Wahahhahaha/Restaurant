<style>
  .activity-log-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 32px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  }

  .activity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
  }

  .activity-title {
    font-size: 28px;
    font-weight: 600;
    color: #7a5e4b;
    margin: 0;
  }

  .activity-table-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(220, 200, 180, 0.1);
    overflow: hidden;
    overflow-x: auto;
  }

  .activity-table {
    width: 100%;
    border-collapse: collapse;
  }

  .activity-table thead {
    background: linear-gradient(135deg, #d9bfa5 0%, #c9a985 100%);
  }

  .activity-table th {
    padding: 16px 20px;
    text-align: left;
    font-weight: 600;
    color: #7a5e4b;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #b99a7e;
  }

  .activity-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #f0e8df;
    color: #5a4a3a;
    font-size: 14px;
  }

  .activity-table tbody tr:hover {
    background-color: #faf7f4;
  }

  .activity-table tbody tr:last-child td {
    border-bottom: none;
  }

  .badge-log {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: capitalize;
  }

  .badge-user {
    background: #e3f2fd;
    color: #1976d2;
  }

  .badge-menu {
    background: #fff3e0;
    color: #f57c00;
  }

  .badge-order {
    background: #e8f5e9;
    color: #388e3c;
  }

  .badge-system {
    background: #f3e5f5;
    color: #7b1fa2;
  }

  .activity-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .activity-username {
    font-weight: 600;
    color: #7a5e4b;
  }

  .activity-description {
    color: #8a7a6a;
    font-size: 13px;
  }

  .activity-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
    color: #9a8a7a;
  }

  .activity-ip {
    font-family: 'Courier New', monospace;
    color: #6a5a4a;
  }

  .activity-location {
    color: #8a7a6a;
  }

  .no-activity {
    text-align: center;
    padding: 60px 20px;
    color: #9a8a7a;
  }

  .no-activity i {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.3;
  }

  .soft-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 32px;
    list-style: none;
    padding: 0;
  }

  .soft-pagination .page-item {
    margin: 0 2px;
  }

  .soft-pagination .page-link {
    padding: 10px 16px;
    border: 1px solid #e0d5c9;
    border-radius: 10px;
    color: #7a5e4b;
    text-decoration: none;
    background: white;
    transition: all 0.2s;
    font-size: 14px;
  }

  .soft-pagination .page-link:hover {
    background: #f5efe8;
    border-color: #d9bfa5;
    transform: translateY(-1px);
  }

  .soft-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #d9bfa5 0%, #c9a985 100%);
    border-color: #b99a7e;
    color: white;
    font-weight: 600;
  }

  .soft-pagination .page-item.disabled .page-link {
    opacity: 0.4;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>

<div class="activity-log-container">
  <div class="activity-header">
    <h1 class="activity-title">
      <i class="bi bi-clock-history"></i> Admin Activity Log
    </h1>
  </div>

  <div class="activity-table-container">
    <?php if (isset($activities) && $activities->count() > 0): ?>
      <table class="activity-table">
        <thead>
          <tr>
            <th>Date/Time</th>
            <th>User</th>
            <th>Action</th>
            <th>IP Address</th>
            <th>Coordinate</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($activities as $activity): ?>
            <tr>
              <td>
                <div class="activity-meta">
                  <?= \Carbon\Carbon::parse($activity->created_at)->format('d M Y') ?>
                  <span style="color: #9a8a7a;">
                    <?= \Carbon\Carbon::parse($activity->created_at)->format('H:i:s') ?>
                  </span>
                </div>
              </td>
              <td>
                <div class="activity-info">
                  <span class="activity-username">
                    <?= htmlspecialchars($activity->username ?? 'System') ?>
                  </span>
                  <?php if(!empty($activity->user_role) && $activity->user_role !== '-'): ?>
                    <small><?= htmlspecialchars($activity->user_role) ?></small>
                  <?php endif; ?>
                </div>
              </td>
              <td>
                <div class="activity-info">
                  <span class="badge-log badge-<?= strtolower($activity->log_name ?? 'default') ?>">
                    <?= htmlspecialchars($activity->log_name ?? 'default') ?>
                  </span>
                  <span class="activity-description">
                    <?= htmlspecialchars($activity->description ?? '') ?>
                  </span>
                  <?php 
                    $props = $activity->properties;
                    if ($props instanceof \Illuminate\Support\Collection) {
                        $props = $props->toArray();
                    }
                    
                    if (isset($props['attributes']) && is_array($props['attributes']) && isset($props['old']) && is_array($props['old'])) {
                        echo '<div class="activity-changes" style="font-size: 11px; color: #6a5a4a; margin-top: 5px; padding-top: 5px; border-top: 1px dashed #e0d5c9;">';
                        foreach ($props['attributes'] as $key => $newValue) {
                            $oldValue = $props['old'][$key] ?? '-';
                            echo "<div style='margin-bottom: 2px;'>changed <strong>" . htmlspecialchars($key) . "</strong> from <em style='color: #d9534f;'>" . htmlspecialchars($oldValue) . "</em> to <strong style='color: #5cb85c;'>" . htmlspecialchars($newValue) . "</strong></div>";
                        }
                        echo '</div>';
                    }
                  ?>
                </div>
              </td>
              <td>
                <div class="activity-meta">
                  <span class="activity-ip">
                    <?= htmlspecialchars($activity->ip_address ?? 'N/A') ?>
                  </span>
                </div>
              </td>
              <td>
                <div class="activity-meta">
                  <span class="activity-location">
                    <?php 
                    $locationText = !empty($activity->location) && $activity->location !== 'Unknown' ? htmlspecialchars($activity->location) : 'Unknown';
                    echo $locationText;
                    
                    if (!empty($activity->lat) && !empty($activity->long)) {
                        echo "<br><small style='color:#999; font-family: monospace;'>(" . htmlspecialchars($activity->lat) . ", " . htmlspecialchars($activity->long) . ")</small>";
                        echo " <a href='https://www.google.com/maps?q=" . htmlspecialchars($activity->lat) . "," . htmlspecialchars($activity->long) . "' target='_blank' style='color:#7a5e4b; text-decoration:none;' title='View on Map'><i class='bi bi-geo-alt-fill'></i></a>";
                    } elseif ($locationText !== 'Unknown') {
                         echo " <a href='https://www.google.com/maps?q=" . urlencode($activity->location) . "' target='_blank' style='color:#7a5e4b; text-decoration:none;'><i class='bi bi-geo-alt'></i></a>";
                    }
                    ?>
                  </span>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="no-activity">
        <i class="bi bi-inbox"></i>
        <p>No activity logs found</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <?php if (isset($activities) && $activities->hasPages()): ?>
    <ul class="soft-pagination">
      <?php if ($activities->onFirstPage()): ?>
        <li class="page-item disabled">
          <a class="page-link" href="#" aria-label="Previous">
            <i class="bi bi-chevron-left"></i> <span>Previous</span>
          </a>
        </li>
      <?php else: ?>
        <li class="page-item">
          <a class="page-link" href="<?= $activities->previousPageUrl() ?>" aria-label="Previous">
            <i class="bi bi-chevron-left"></i> <span>Previous</span>
          </a>
        </li>
      <?php endif; ?>

      <?php foreach ($activities->getUrlRange(1, $activities->lastPage()) as $page => $url): ?>
        <li class="page-item <?= $activities->currentPage() == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= $url ?>"><?= $page ?></a>
        </li>
      <?php endforeach; ?>

      <?php if ($activities->hasMorePages()): ?>
        <li class="page-item">
          <a class="page-link" href="<?= $activities->nextPageUrl() ?>" aria-label="Next">
            <span>Next</span> <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php else: ?>
        <li class="page-item disabled">
          <a class="page-link" href="#" aria-label="Next">
            <span>Next</span> <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  <?php endif; ?>
</div>