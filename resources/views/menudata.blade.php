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
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(rgba(122, 94, 75, 0.85), rgba(122, 94, 75, 0.85)), 
                  url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200') center/cover no-repeat;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      padding: 0 20px;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .main-container {
      max-width: 1200px;
      margin: -40px auto 60px;
      padding: 0 20px;
      position: relative;
      z-index: 2;
    }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      text-align: center;
      margin: 0 0 30px;
      position: relative;
      color: var(--brown);
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      width: 70px;
      height: 3px;
      background: var(--warm-beige);
    }

    /* Action Bar */
    .action-bar {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-bottom: 32px;
      background: white;
      padding: 24px;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .search-form {
      display: flex;
      gap: 12px;
      max-width: 500px;
      width: 100%;
    }

    .search-input-wrapper {
      position: relative;
      flex: 1;
    }

    .search-input {
      width: 100%;
      padding: 12px 20px 12px 44px;
      font-size: 15px;
      border: 1px solid #e9d7c7;
      border-radius: 16px;
      background: #fdf8f4;
      color: var(--brown);
      transition: all 0.25s ease;
    }

    .search-input:focus {
      outline: none;
      border-color: var(--warm-beige);
      background: white;
      box-shadow: 0 0 0 3px rgba(217, 191, 165, 0.2);
    }

    .search-icon {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--light-brown);
      font-size: 18px;
    }

    /* Action Row (Category + Buttons) */
    .action-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      gap: 20px;
    }

    /* Category Filter */
    .category-filter {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin: 0;
    }

    .cat-btn {
      padding: 8px 16px;
      border-radius: 50px;
      border: 1px solid var(--brown);
      background: white;
      color: var(--brown);
      cursor: pointer;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .cat-btn.active,
    .cat-btn:hover {
      background: var(--brown);
      color: white;
    }

    /* Action Buttons */
    .action-buttons {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 12px;
    }

    .import-export-group {
      display: flex;
      gap: 8px;
    }

    /* Tombol Admin Add */
    .btn-admin-add {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--warm-beige);
      color: var(--brown);
      font-weight: 600;
      font-size: 16px;
      padding: 12px 24px;
      border-radius: 50px;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(232, 213, 196, 0.35);
      transition: all 0.25s ease;
      border: none;
      cursor: pointer;
    }

    .btn-admin-add:hover {
      background: #d9bfa5;
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(232, 213, 196, 0.45);
    }

    .export-btn {
      background-color: #9c8a7d !important;
      color: white !important;
      padding: 8px 16px !important;
      font-size: 14px !important;
      box-shadow: 0 3px 8px rgba(76, 175, 80, 0.3) !important;
    }

    .import-btn {
      background-color: #9c8a7d !important;
      color: white !important;
      padding: 8px 16px !important;
      font-size: 14px !important;
      box-shadow: 0 3px 8px rgba(0, 140, 186, 0.3) !important;
    }

    /* Import Form */
    #importMenuForm {
      display: none;
      position: absolute;
      top: 100%;
      right: 0;
      padding: 20px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
      z-index: 1000;
      width: 320px;
      border: 1px solid var(--warm-beige);
    }

    #importMenuForm h6 {
      font-weight: 600;
      margin-bottom: 12px;
      color: var(--brown);
    }

    #importMenuForm input[type="file"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #e9d7c7;
      border-radius: 8px;
      font-size: 14px;
    }

    #importMenuForm button {
      padding: 8px 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      background: var(--warm-beige);
      color: var(--brown);
    }

    /* Menu Grid */
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 32px;
    }

    .menu-card-link {
      text-decoration: none !important;
      color: inherit !important;
      display: block;
    }

    .menu-card {
      background: white;
      border-radius: 22px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.1);
      overflow: hidden;
      position: relative;
      transition: transform 0.3s ease;
    }

    .menu-card:hover {
      transform: translateY(-6px);
    }

    .menu-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .menu-img-wrapper {
      height: 200px;
      overflow: hidden;
    }

    .menu-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .menu-card:hover .menu-img {
      transform: scale(1.05);
    }

    .menu-body {
      padding: 24px;
    }

    .menu-title {
      font-size: 1.4rem;
      margin-bottom: 8px;
      color: var(--brown);
    }

    .menu-desc {
      color: var(--light-brown);
      font-size: 0.95rem;
      margin-bottom: 12px;
      min-height: 60px;
    }

    .menu-price {
      font-weight: 700;
      font-size: 1.2rem;
      color: var(--brown);
      margin: 12px 0;
    }

    .stock-badge.low {
      display: inline-block;
      background: #fff5d6;
      color: #8a6d2f;
      padding: 4px 12px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 600;
      margin-top: 8px;
    }

    /* Tombol Aksi */
    .btn-add-cart,
    .btn-edit {
      width: 100%;
      padding: 12px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 12px;
      text-align: center;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.2s ease;
      border: none;
      cursor: pointer;
    }

    .btn-add-cart {
      background: var(--warm-beige);
      color: var(--brown);
      box-shadow: 0 4px 12px rgba(232, 213, 196, 0.3);
    }

    .btn-add-cart:hover {
      background: #d9bfa5;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(232, 213, 196, 0.4);
    }

    .btn-edit {
      background: #f0e6d2;
      color: #8b6b45;
      box-shadow: 0 4px 10px rgba(220, 200, 180, 0.2);
    }

    .btn-edit:hover {
      background: #e8d5c4;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(220, 200, 180, 0.25);
    }

    /* Pagination */
    .soft-pagination {
      display: flex;
      list-style: none;
      padding: 0;
      margin: 40px auto 0;
      gap: 8px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .soft-pagination .page-link {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 14px;
      font-weight: 500;
      color: var(--brown);
      text-decoration: none;
      background: white;
      border: 1px solid #e9d7c7;
      border-radius: 12px;
      padding: 10px 16px;
      transition: all 0.2s ease;
      min-width: 40px;
      text-align: center;
    }

    .soft-pagination .page-link:hover:not(.disabled) {
      background: var(--sand);
      border-color: var(--warm-beige);
      color: var(--warm-beige);
      transform: translateY(-2px);
    }

    .soft-pagination .page-item.active .page-link {
      background: var(--warm-beige);
      color: white;
      border-color: var(--warm-beige);
      box-shadow: 0 4px 10px rgba(220, 200, 180, 0.2);
    }

    .soft-pagination i {
      font-size: 16px;
      line-height: 1;
    }

    /* Responsif */
    @media (max-width: 992px) {
      .action-row {
        flex-direction: column;
        align-items: stretch;
      }
      .action-buttons {
        align-items: stretch;
      }
      .import-export-group {
        justify-content: center;
      }
    }

    @media (max-width: 768px) {
      .hero { height: 50vh; }
      .hero h1 { font-size: 2.2rem; }
      .menu-grid { grid-template-columns: 1fr; }
    }
  </style>

  <section class="hero">
    <div class="hero-content">
      <h1>Our Menu</h1>
    </div>
  </section>

  <div class="main-container">
    <div class="action-bar">
      <!-- Baris 1: Search -->
      <div class="search-form">
        <div class="search-input-wrapper">
          <i class="bi bi-search search-icon"></i>
          <input type="text" 
                 id="menuSearch" 
                 class="search-input" 
                 placeholder="Search menu...">
        </div>
      </div>

      <!-- Baris 2: Category (kiri) + Tombol (kanan) -->
      <div class="action-row">
        <div class="category-filter">
          <button class="cat-btn active" data-id="all">All</button>
          <?php foreach ($categories as $cat) { ?>
            <button class="cat-btn" data-id="<?= $cat->id ?>">
              <?= htmlspecialchars(trim($cat->name)) ?>
            </button>
          <?php } ?>
        </div>

        <div class="action-buttons">
          <?php if (session('roleid') == 8 || session('roleid') == 1 || session('levelid') == 3) { ?>
            <button type="submit" class="btn-admin-add" onclick="openAddMenu()">
              <i class="bi bi-plus-circle"></i> Add New Menu
            </button>
            
            <?php if (session('roleid')==8 || session('roleid')==1 || session('levelid')==3) { ?>
              <div class="import-export-group" style="position: relative;">
                <a href="/menu/export" class="btn-admin-add export-btn">Export</a>
                <button type="button" class="btn-admin-add import-btn" onclick="document.getElementById('importMenuForm').style.display='block'">Import</button>
                
                <form id="importMenuForm" action="/menu/import" method="POST" enctype="multipart/form-data">
                  @csrf
                  <h6>Import Menu (Excel)</h6>
                  <div class="mb-3">
                    <input type="file" name="file" required accept=".xlsx, .xls">
                  </div>
                  <div style="text-align: right; display: flex; gap: 8px; justify-content: flex-end;">
                    <button type="button" onclick="document.getElementById('importMenuForm').style.display='none'" style="background: #ccc;">Cancel</button>
                    <button type="submit">Upload</button>
                  </div>
                </form>
              </div>
            <?php } ?>
          <?php } ?>
        </div>
      </div>
    </div>

    <div class="menu-grid" id="menuGrid">
      <?php foreach ($data as $key) { ?>
        <?php if($key->stock > 0) { ?>
          <div class="menu-card" id="menuCard_<?= $key->menuid ?>">
            <div class="menu-img-wrapper">
              <a href="/menu/detail/<?= $key->menuid ?>" class="menu-card-link">
                <img src="<?= asset('storage/' . $key->picture) ?>" class="menu-img" alt="<?= htmlspecialchars($key->menuname) ?>">
              </a>
            </div>
            <div class="menu-body">
              <a href="/menu/detail/<?= $key->menuid ?>" class="menu-card-link">
                <h3 class="menu-title"><?= htmlspecialchars($key->menuname) ?></h3>
              </a>
              <p class="menu-desc"><?= htmlspecialchars($key->detail) ?></p>
              <div class="menu-price">Rp <?= number_format($key->price, 0, ',', '.') ?></div>

              <?php if($key->stock < 10) { ?>
                <span class="stock-badge low">Limited stock</span>
              <?php } ?>

              <?php if (session('levelid') == 2 || session('levelid') == 3) { ?>
                <form class="addcart-form" action="/addcart" method="post">
                  @csrf
                  <input type="hidden" name="menuid" value="<?= $key->menuid ?>">
                  <input type="hidden" name="menuname" value="<?= htmlspecialchars($key->menuname) ?>">
                  <input type="hidden" name="price" value="<?= $key->price ?>">
                  <button type="submit" class="btn-add-cart">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                  </button>
                </form>
              <?php } ?>

              <?php if (session('roleid') == 8 || session('roleid') == 1 || session('levelid') == 3) { ?>
                <div class="admin-actions">
                  <button type="button" class="btn-edit" onclick="openDetailMenu('<?= $key->menuid ?>', '<?= htmlspecialchars($key->menuname) ?>', '<?= $key->price ?>', '<?= htmlspecialchars($key->detail) ?>','<?= htmlspecialchars($key->stock) ?>','<?= htmlspecialchars($key->categoryid) ?>')">Detail</button>
                </div>
              <?php } ?>
            </div>
          </div>
        <?php } ?>
      <?php } ?>
    </div>

    <?php if (isset($data) && $data->hasPages()) { ?>
      <ul class="soft-pagination">
        <?php if ($data->onFirstPage()) { ?>
          <li class="page-item disabled">
            <a class="page-link" href="#" aria-label="Previous">
              <i class="bi bi-chevron-left"></i> Previous
            </a>
          </li>
        <?php } else { ?>
          <li class="page-item">
            <a class="page-link" href="<?= $data->previousPageUrl() ?>" aria-label="Previous">
              <i class="bi bi-chevron-left"></i> Previous
            </a>
          </li>
        <?php } ?>

        <?php foreach ($data->getUrlRange(1, $data->lastPage()) as $page => $url) { ?>
          <li class="page-item <?= $data->currentPage() == $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= $url ?>"><?= $page ?></a>
          </li>
        <?php } ?>

        <?php if ($data->hasMorePages()) { ?>
          <li class="page-item">
            <a class="page-link" href="<?= $data->nextPageUrl() ?>" aria-label="Next">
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
  </div>

  <!-- Modal Add Menu -->
  <div class="modal fade" id="addMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
        <div class="modal-header" style="background: var(--warm-beige); color: var(--brown); border: none;">
          <h5 class="modal-title fw-bold">Add New Menu</h5>
          <button type="button" class="btn-close" id="btnClose" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="addMenuForm" action="/savemenu/0" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body" style="padding: 24px;">
            <div class="mb-3">
              <label class="form-label fw-bold">Menu Name</label>
              <input type="text" name="menuname" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Price</label>
              <input type="number" name="price" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Stock</label>
              <input type="number" name="stock" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
               <label class="form-label fw-bold">Category</label>
               <select name="categoryid" class="form-select" required style="border-radius: 10px;">
                 @foreach($categories as $cat)
                   <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                 @endforeach
               </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Description</label>
              <textarea name="detail" class="form-control" rows="3" style="border-radius: 10px;"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Image</label>
              <input type="file" name="pic" class="form-control" style="border-radius: 10px;">
            </div>
          </div>
          <div class="modal-footer" style="border: none; padding: 0 24px 24px;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Cancel</button>
            <button type="submit" class="btn" style="background: var(--brown); color: white; border-radius: 10px;">Save Menu</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Detail/Edit Menu -->
  <div class="modal fade" id="DetailMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
        <div class="modal-header" style="background: var(--warm-beige); color: var(--brown); border: none;">
          <h5 class="modal-title fw-bold">Edit Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editMenu" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="modalMenuId" name="menuid">
          <div class="modal-body" style="padding: 24px;">
            <div class="mb-3">
              <label class="form-label fw-bold">Menu Name</label>
              <input type="text" id="modalName" name="menuname" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Price</label>
              <input type="number" id="modalPrice" name="price" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Stock</label>
              <input type="number" id="modalStock" name="stock" class="form-control" required style="border-radius: 10px;">
            </div>
            <div class="mb-3">
               <label class="form-label fw-bold">Category</label>
               <select id="modalCategoryedit" name="categoryid" class="form-select" required style="border-radius: 10px;">
                 @foreach($categories as $cat)
                   <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                 @endforeach
               </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Description</label>
              <textarea id="modalDetail" name="detail" class="form-control" rows="3" style="border-radius: 10px;"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Image (Leave empty to keep current)</label>
              <input type="file" name="pic" class="form-control" style="border-radius: 10px;">
            </div>
          </div>
          <div class="modal-footer" style="border: none; padding: 0 24px 24px;">
            <button type="button" id="btnDelete" class="btn btn-danger" style="border-radius: 10px; margin-right: auto;">Delete</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Cancel</button>
            <button type="button" id="btnEdit" class="btn" style="background: var(--brown); color: white; border-radius: 10px;">Update Menu</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    window.USER_ROLE  = <?= session('roleid') ?>;
    window.USER_LEVEL = <?= session('levelid') ?>;
  </script>

  <script>
    closeAddMenu();
    closeDetailMenu();
    updateCartUI();
  </script>
  @stack('scripts')
