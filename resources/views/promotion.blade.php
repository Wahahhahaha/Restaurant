
<title>Promotion</title>

<style>

  body {
    font-family: 'Inter', sans-serif;
    background: var(--beige);
    color: var(--brown);
    line-height: 1.6;
  }

  /* Hero Section */
  .hero {
    background: linear-gradient(rgba(122, 94, 75, 0.75), rgba(122, 94, 75, 0.75)), 
    url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600') center/cover no-repeat;
    height: 40vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    padding: 0 20px;
    position: relative;
    z-index: 1;
  }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 0 2px 6px rgba(0,0,0,0.4);
  }


  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 32px;
  }

  .page-title {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--warm-beige);
  }

  .btn-admin-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--warm-beige);
    color: var(--brown);
    font-weight: 600;
    font-size: 17px;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 6px 18px rgba(232, 213, 196, 0.35);
    transition: all 0.25s ease;
    border: none;
    font-family: 'Inter', sans-serif;
  }

  .btn-admin-add:hover {
    background: #d9bfa5;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(232, 213, 196, 0.45);
  }

  .btn-add-cart,
  .btn-edit,
  .btn-delete {
    flex: 1;
    min-width: 120px;
    padding: 12px 16px;
    font-size: 15px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    border: none;
    border-radius: 14px;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
  }
  .modal-content {
    background: #fff;
    padding: 20px 25px;
    border-radius: 8px;
    width: 380px;
    max-width: 90%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
  }
  .modal-title {
    text-align: center;
    margin-bottom: 15px;
    font-weight: bold;
    color: #7A5E4B;
  }
</style>
</head>
<body>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Special Promotions</h1>
      <p>Enjoy curated combo deals with exclusive discounts for our loyal customers.</p>
    </div>
  </section>

  <div class="main-container">
    <div class="page-header">
      <h3 class="page-title">Today's Deals</h3>

      <?php if (session('levelid') == 1 || session('levelid') == 3) { ?>
        <button class="btn-admin-add" onclick="openAddPromotion()">
          <i class="bi bi-plus-circle me-2"></i> Add Promotion
        </button>
        <div class="import-export-group" style="position: relative; display: inline-block; margin-left: 10px;">
          <a href="/promotions/export" class="btn-admin-add" style="background-color:#9c8a7d; color:white;">Export</a>
          <button type="button" class="btn-admin-add" style="background-color:#9c8a7d; color:white;" onclick="document.getElementById('importPromotionForm').style.display='block'">Import</button>
          
          <form id="importPromotionForm" action="/promotions/import" method="POST" enctype="multipart/form-data" style="display:none; position:absolute; top:100%; left:0; z-index:9999; background:white; border:1px solid #eee; border-radius:16px; padding:16px; box-shadow:0 5px 20px rgba(0,0,0,0.2); width:320px;">
            @csrf
            <h6 style="margin:0 0 10px 0;">Import Promotions (Excel)</h6>
            <div class="mb-2">
              <input type="file" name="file" required accept=".xlsx,.xls">
            </div>
            <div style="text-align: right; display:flex; gap:8px; justify-content:flex-end;">
              <button type="button" onclick="document.getElementById('importPromotionForm').style.display='none'" style="background:#ccc; border:none; border-radius:8px; padding:6px 12px;">Cancel</button>
              <button type="submit" style="background:#7A5E4B; color:white; border:none; border-radius:8px; padding:6px 12px;">Upload</button>
            </div>
          </form>
        </div>
      <?php } ?>

    </div>

    <div class="promo-grid" id="promoGrid">
      @foreach($promotions as $promo)
      <div class="promo-card"
     id="promoCard_{{ $promo['promotionid'] }}"
     data-promotionname="{{ $promo['promotionname'] }}">


        <h5 class="promo-title">{{ $promo['promotionname'] }}</h5>

        @if(!empty($promo['start_time']) && !empty($promo['end_time']))
          <div class="promo-time" style="font-size: 0.9rem; color: #666; margin-bottom: 10px;">
            <i class="bi bi-clock"></i> {{ date('H:i', strtotime($promo['start_time'])) }} - {{ date('H:i', strtotime($promo['end_time'])) }}
          </div>
        @endif

        <ul class="menu-list">
          @foreach($promo['menus'] as $menu)
          <li class="menu-item">{{ $menu['name'] }} — Rp {{ number_format($menu['price'], 0, ',', '.') }}</li>
          @endforeach
        </ul>

        <div class="divider"></div>

        <div class="promo-total">
          <span>Total:</span>
          <span>Rp {{ number_format($promo['total'], 0, ',', '.') }}</span>
        </div>

        <?php if(session('levelid') == 2 || session('levelid') == 3) { ?>
          <form action="/addcart" method="POST" class="promo-actions">
            @csrf
            <input type="hidden" name="menuid" value="{{ $promo['promotionid'] }}">
            <input type="hidden" name="menuname" value="{{ $promo['promotionname'] }}">
            <input type="hidden" name="promotionid" value="{{ $promo['promotionid'] }}">
            <input type="hidden" name="promotionname" value="{{ $promo['promotionname'] }}">
            <input type="hidden" name="price" value="{{ $promo['total'] }}">
            <button type="submit" class="btn-add-cart">Add to Cart</button>
          </form>
        <?php } ?>
<br>
        <?php if(session('levelid') == 1 || session('levelid') == 3) { ?>
          <div class="promo-actions">
           <button
           class="btn-edit"
           onclick='openDetailPromotion(
            "<?= $promo['promotionid'] ?>",
            "<?= htmlspecialchars($promo['promotionname'], ENT_QUOTES) ?>",
            <?= json_encode($promo['prices'] ?? []) ?>,
            "<?= $promo['start_time'] ?? '' ?>",
            "<?= $promo['end_time'] ?? '' ?>")'>
            Detail
          </button>

        </div>
      <?php } ?>
    </div>
     @endforeach
   </div>
 </div>


 <!-- MODAL ADD PROMOTION -->
 <div id="AddPromotion" class="modal fade">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 24px; background: white; padding: 20px; max-width: 800px; width: 90%; margin: 0 auto;">

      <div class="modal-header">
        <h5 class="modal-title" style="font-family:'Playfair Display', serif; font-size:22px; font-weight:700;">
        Add Promotion
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" id="btnCloseAddPromo"></button>
    </div>

    <form id="addPromotionForm" action="/savepromotion" method="POST" class="was-validated">
      @csrf

      <div class="form-group">
        <div id="promotionGrid">
        <label class="form-label">Promotion Name</label>
        <input type="text" class="form-control" name="promotionname" required>
      </div>

      <div class="row mt-3">
          <div class="col-md-6">
              <label class="form-label">Start Time (Optional)</label>
              <input type="time" class="form-control" name="start_time">
          </div>
          <div class="col-md-6">
              <label class="form-label">End Time (Optional)</label>
              <input type="time" class="form-control" name="end_time">
          </div>
      </div>

      <div class="form-group">
        <label class="form-label mt-3">Menus & Prices</label>

        <div class="menu-card mt-2">

      
          <div class="search-form d-flex align-items-center gap-2 mt-2 mb-3">
            <div class="search-input-wrapper" style="position: relative; flex-grow: 1;">
              <i class="bi bi-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #888; font-size: 0.9rem;"></i>
              <input type="text" id="addMenuSearch"
                     class="form-control"
                     placeholder="Search menu..."
                     style="border-radius: 8px; border: 1px solid #ccc; padding: 8px 12px 8px 32px; font-size: 14px;background-image: none;">
            </div>

        <button id="btnAddSearch" type="button" class="search-btn" >Search</button>
<!--         <button id="btnReset" type="button" class="search-btn">Reset</button>
 -->      </div>

          <div class="menu-card" style="background: #fafafa; border: 1px solid #eee; border-radius: 10px; padding: 12px; max-height: 280px; overflow-y: auto;">
             <div id="addPromoMenuList">
                @include('partials.menu_list', ['ban' => $ban])
             </div>
        </div>
      </div>
      </div>

    <div id="addMenuPagination">
        @include('partials.menu_pagination', ['ban' => $ban])
    </div>
</div>

      <div class="modal-footer mt-3">
        <button type="submit" class="btn-edit">Save</button>
      </div>
    </div>
    </form>
  </div>
</div>
</div>

<!-- MODAL DETAIL PROMOTION -->
<div id="DetailPromotion" class="modal fade">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 24px; background: white; padding: 20px; max-width: 800px; width: 90%; margin: 0 auto; box-shadow: 0 4px 16px rgba(0,0,0,0.06);">

      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title" style="font-family:'Playfair Display', serif; font-size:22px; font-weight:700;">
          Detail Promotion
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" id="btnClose" aria-label="Close"></button>
      </div>

      <form id="detailPromotionForm" method="POST" class="was-validated mt-3">
        @csrf

        

        <!-- Promotion Name -->
        <div class="form-group mb-4">
          <label class="form-label">Promotion Name</label>
          <input type="text" class="form-control" id="detailPromotionName" name="promotionname" required
                 style="border-radius: 8px; border: 1px solid #ccc; padding: 8px 12px; font-size: 15px; background-image: none;">
          <div class="invalid-feedback">This field is required.</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label">Start Time (Optional)</label>
                <input type="time" class="form-control" id="detailStartTime" name="start_time">
            </div>
            <div class="col-md-6">
                <label class="form-label">End Time (Optional)</label>
                <input type="time" class="form-control" id="detailEndTime" name="end_time">
            </div>
        </div>

        <!-- Menu & Prices -->
        <div class="form-group">
          <label class="form-label">Menus & Prices</label>

          <!-- Search Bar -->
          <div class="search-form d-flex align-items-center gap-2 mt-2 mb-3">
            <div class="search-input-wrapper" style="position: relative; flex-grow: 1;">
              <i class="bi bi-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #888; font-size: 0.9rem;"></i>
              <input type="text" id="detailMenuSearch"
                     class="form-control"
                     placeholder="Search menu..."
                     style="border-radius: 8px; border: 1px solid #ccc; padding: 8px 12px 8px 32px; font-size: 14px; background-image: none;">
            </div>
            <button id="btnDetailSearch" type="button" class="search-btn">
              Search
            </button>
          </div>

          <!-- Menu List -->
          <div class="menu-card" style="background: #fafafa; border: 1px solid #eee; border-radius: 10px; padding: 12px; max-height: 280px; overflow-y: auto;">
            <div id="detailPromoMenuList">
               <!-- Content loaded via AJAX -->
               <div class="text-center py-4 text-muted">
                <div class="spinner-border spinner-border-sm mb-2" role="status"></div>
                <div>Loading menus...</div>
              </div>
            </div>
          </div>
        </div>

        <div id="detailPromoPagination" class="d-flex justify-content-center mt-3"></div>



        <!-- Footer Buttons -->
        <div class="modal-footer border-0 p-0 mt-4 d-flex justify-content-end gap-2">
          <button type="button" id="btnDeletePromotion" class="btn-delete">Delete</button>
          <button type="submit" id="btnEditPromotion" class="btn-edit" >
            Edit
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    window.levelid = {{ session('levelid') }};
    window.csrf = "{{ csrf_token() }}";
</script>

<script>
    updateCartUI();
</script>

@include('partials.ajax_script')

