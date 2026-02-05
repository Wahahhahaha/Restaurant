<?php if ($ban->hasPages()) { ?>
    <ul class="soft-pagination">
      <?php if ($ban->onFirstPage()) { ?>
        <li class="page-item disabled">
          <a class="page-link" href="#" aria-label="Previous">
            <i class="bi bi-chevron-left"></i> Previous
          </a>
        </li>
      <?php } else { ?>
        <li class="page-item">
          <a class="page-link" href="<?= $ban->previousPageUrl() ?>" aria-label="Previous">
            <i class="bi bi-chevron-left"></i> Previous
          </a>
        </li>
      <?php } ?>

      <?php foreach ($ban->getUrlRange(1, $ban->lastPage()) as $page => $url) { ?>
        <li class="page-item <?= $ban->currentPage() == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= $url ?>"><?= $page ?></a>
        </li>
      <?php } ?>

      <?php if ($ban->hasMorePages()) { ?>
        <li class="page-item">
          <a class="page-link" href="<?= $ban->nextPageUrl() ?>" aria-label="Next">
            Next <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php } else { ?>
        <li class="page-item disabled">
          <a class="page-link" href="#" aria-label="Next">
            Next <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php } ?>
    </ul>
<?php } ?>
