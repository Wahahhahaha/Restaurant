


function reload(){
      let last = null;

    setInterval(function() {
        $.ajax({
            url: window.location.href,
            cache: false,
            success: function(v) {
                if (last === null) {
                    last = v.trim();
                } else if (last !== v.trim()) {
                    location.reload();
                }
            }
        });
    }, 2000);
    }

    function LoginError() {
let modal = new bootstrap.Modal(document.getElementById('login'));
    modal.show();
}

// ================================== HOME ========================================

document.addEventListener('DOMContentLoaded', function () {

  const canvas = document.getElementById('salesChart');

  // ❗ JIKA HALAMAN TIDAK PUNYA CHART → STOP
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  let chart;

  let currentType = 'daily';
  let currentChartType = 'bar';

  function loadChart(type = currentType, chartType = currentChartType) {
    currentType = type;
    currentChartType = chartType;

    fetch(`/sales/chart?type=${type}`)
      .then(res => res.json())
      .then(data => {

        const labels = data.map(item => item.label);
        const totals = data.map(item => item.total);

        if (chart) chart.destroy();

        const baseColor = '#7A5E4B';
        const pieColors = [
            '#7A5E4B', '#9C7C64', '#BE9B7B', '#E0B993', '#F2D8B3', '#D4B48F', '#B6906B'
        ];

        let config = {
          type: chartType,
          data: {
            labels: labels,
            datasets: [{
              label: 'Total Sales (Rp)',
              data: totals,
              backgroundColor: chartType === 'pie' ? pieColors : baseColor,
              borderColor: baseColor,
              borderWidth: 1,
              fill: chartType !== 'line' // Default fill for bar, no fill for line usually (or explicit false)
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { display: chartType === 'pie' }
            },
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
              }
            }
          }
        };

        if (chartType === 'line') {
            config.data.datasets[0].fill = false;
            config.data.datasets[0].tension = 0.1;
        }

        if (chartType === 'pie') {
            delete config.options.scales;
        }

        chart = new Chart(ctx, config);
      });
  }

  loadChart();

  document.querySelectorAll('.btn-time').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.btn-time').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      loadChart(this.dataset.type, currentChartType);
    });
  });

  document.querySelectorAll('.btn-chart-type').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.btn-chart-type').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      loadChart(currentType, this.dataset.chart);
    });
  });

});



// ================================== MENU ========================================

function openAddMenu() {
     const modal = new bootstrap.Modal(document.getElementById('addMenu'));
    modal.show();
}

function closeAddMenu() {
    const modal = document.getElementById('addMenu');
    document.getElementById('btnClose').onclick = () => modal.style.display = 'none';

    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = 'none';
    };
}

$(document).ready(function () {

    // Cegah double binding dengan .off()
    $("#addMenuForm").off("submit").on("submit", function (e) {
        e.preventDefault();

        // 1. Ambil tombol submit
        const btnSubmit = $(this).find('button[type="submit"]');
        const originalText = btnSubmit.text();

        // 2. Disable tombol
        btnSubmit.prop('disabled', true).text('Saving...');

        let formData = new FormData(this);

        fetch(this.action, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                const menuGrid = document.getElementById('menuGrid');

                // HTML item baru
                const newItem = `
                    <div class="menu-card" id="menuCard_${res.data.menuid}">
                        <div class="menu-img-wrapper">
                            <img src="${res.data.picture ? '/storage/' + res.data.picture : '/images/default-menu.jpg'}" class="menu-img">
                        </div>

                        <div class="menu-body">
                            <h3 class="menu-title">${res.data.menuname}</h3>
                            <p class="menu-desc">${res.data.detail}</p>
                            <div class="menu-price">Rp ${Number(res.data.price).toLocaleString()}</div>

                            <div class="admin-actions">
                                <button type="button" class="btn-edit"
                                    onclick="openDetailMenu('${res.data.menuid}', '${res.data.menuname}', '${res.data.price}', '${res.data.detail}', '${res.data.stock}', '${res.data.categoryid}')">
                                    Action
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // INSERT SESUAI ABJAD
                const cards = Array.from(menuGrid.querySelectorAll('.menu-card'));
                let inserted = false;

                for (let card of cards) {
                    const title = card.querySelector('.menu-title').innerText.trim();
                    if (res.data.menuname.localeCompare(title, 'id', { sensitivity: 'base' }) < 0) {
                        card.insertAdjacentHTML('beforebegin', newItem);
                        inserted = true;
                        break;
                    }
                }

                if (!inserted) {
                    menuGrid.insertAdjacentHTML('beforeend', newItem);
                }

                // Tutup modal & Reset form
                $("#addMenu").modal("hide");
                this.reset();
            }
        })
        .catch(err => {
            console.error(err);
            alert("Terjadi kesalahan saat menyimpan menu.");
        })
        .finally(() => {
            // 3. Enable kembali tombol (wajib di finally agar selalu jalan)
            btnSubmit.prop('disabled', false).text(originalText);
        });
    });
});



function openDetailMenu(menuid, menuname, price, detail, stock,categoryid) {

    document.getElementById('modalMenuId').value = menuid;
    document.getElementById('modalName').value   = menuname;
    document.getElementById('modalPrice').value  = price;
    document.getElementById('modalDetail').value = detail;
    document.getElementById('modalStock').value = stock;

    // 🔥 SET CATEGORY
    document.getElementById('modalCategoryedit').value = categoryid;

    const modalEl = document.getElementById('DetailMenu');
    const modal   = new bootstrap.Modal(modalEl);
    modal.show();

    // reset event
    let btnEdit = document.getElementById('btnEdit');
    btnEdit.replaceWith(btnEdit.cloneNode(true));
    btnEdit = document.getElementById('btnEdit');

    btnEdit.onclick = function () {
        const form = document.getElementById('editMenu');
        const formData = new FormData(form);

        fetch(`/savemenu/${menuid}`, {
            method: "POST",
            body: formData,
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.json())
        .then(data => {
            console.log(data);
            if (!data.success) {
                alert("Gagal update menu");
                return;
            }

            // update card
            const card = document.getElementById(`menuCard_${menuid}`);
            if (card) {
                card.querySelector(".menu-title").innerText = data.data.menuname;
                card.querySelector(".menu-desc").innerText  = data.data.detail;
                card.querySelector(".menu-price").innerText =
                    "Rp " + Number(data.data.price).toLocaleString('id-ID');

                if (data.data.picture) {
                    card.querySelector(".menu-img").src =
                        `/storage/${data.data.picture}`;
                }
            }

            modal.hide();
        });
    };


    // =====================
    // BTN DELETE (AMAN)
    // =====================
    let btnDelete = document.getElementById('btnDelete');
    btnDelete.replaceWith(btnDelete.cloneNode(true));
    btnDelete = document.getElementById('btnDelete');

    btnDelete.onclick = function () {
        if (!confirm("Are you sure to delete this menu?")) return;

        fetch(`/deletemenu/${menuid}`, { method: "GET" })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const card = document.getElementById(`menuCard_${menuid}`);
                if (card) card.remove();
                modal.hide();
            }
        });
    };
}



function closeDetailMenu() {
    const modal = document.getElementById('DetailMenu');
    document.getElementById('btnClose').onclick = () => modal.style.display = 'none';

    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = 'none';
    };
}

document.addEventListener('DOMContentLoaded', function () {

    const grid        = document.getElementById('menuGrid');
    const searchInput = document.getElementById('menuSearch');
    const catButtons  = document.querySelectorAll('.cat-btn');

    if (!grid || !searchInput) return;

    let activeCategory = 'all';
    let controller     = null;

    // =========================
    // LOAD MENU (CORE FUNCTION)
    // =========================
    function loadMenu() {

        const keyword = searchInput.value.trim();

        if (controller) controller.abort();
        controller = new AbortController();

        fetch(`/menu/filter?category=${activeCategory}&search=${encodeURIComponent(keyword)}`, {
            signal: controller.signal
        })
        .then(res => res.json())
        .then(res => {

            grid.innerHTML = '';

            if (!res.data || res.data.length === 0) {
                grid.innerHTML = `
                    <p style="width:100%;text-align:center">
                        Menu not found
                    </p>`;
                return;
            }

            res.data.forEach(menu => {

                let buyerButtons = '';
                let adminButtons = '';
                let stockBadge   = '';

                // BUYER
                if (window.USER_LEVEL === 2 && menu.stock > 0) {
                    buyerButtons = `
                        <form class="addcart-form" action="/addcart" method="POST">
                            <input type="hidden" name="_token"
                                value="${document.querySelector('meta[name=csrf-token]').content}">
                            <input type="hidden" name="menuid" value="${menu.menuid}">
                            <input type="hidden" name="menuname" value="${menu.menuname}">
                            <input type="hidden" name="price" value="${menu.price}">
                            <button type="submit" class="btn-add-cart">
                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                            </button>
                        </form>
                    `;
                }

                // ADMIN
                if (window.USER_ROLE === 8 || window.USER_ROLE === 1 || window.USER_LEVEL === 3) {
                    adminButtons = `
                        <div class="admin-actions">
                            <button type="button" class="btn-edit"
                              onclick='openDetailMenu(
                                "${menu.menuid}",
                                ${JSON.stringify(menu.menuname)},
                                "${menu.price}",
                                ${JSON.stringify(menu.detail)},
                                "${menu.stock}",
                                "${menu.categoryid}"
                              )'>
                              Detail
                            </button>
                        </div>
                    `;
                }

                // STOCK BADGE
                if (menu.stock < 10 && menu.stock > 0) {
                    stockBadge = `<span class="stock-badge low">Limited stock</span>`;
                }

                grid.insertAdjacentHTML('beforeend', `
                    <div class="menu-card">
                        <div class="menu-img-wrapper">
                            <img src="/storage/${menu.picture}" class="menu-img">
                        </div>
                        <div class="menu-body">
                            <h3 class="menu-title">${menu.menuname}</h3>
                            <p class="menu-desc">${menu.detail}</p>
                            <div class="menu-price">
                                Rp ${Number(menu.price).toLocaleString('id-ID')}
                            </div>
                            ${stockBadge}
                            ${buyerButtons}
                            ${adminButtons}
                        </div>
                    </div>
                `);
            });
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error(err);
            }
        });
    }

    // =========================
    // SEARCH REALTIME
    // =========================
    searchInput.addEventListener('input', loadMenu);

    // =========================
    // CATEGORY FILTER
    // =========================
    catButtons.forEach(btn => {
        btn.addEventListener('click', function () {

            catButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            activeCategory = this.dataset.id;
            loadMenu();
        });
    });

});



// =================================== PROMOTION ==============================================

function openAddPromotion() {
     const modal = new bootstrap.Modal(document.getElementById('AddPromotion'));
    modal.show();
}

function sortPromoCards() {
    const grid = document.querySelector('.promo-grid');
    if (!grid) return;

    // Ambil semua card
    let cards = Array.from(grid.querySelectorAll('.promo-card'));

    // Urut ASC berdasarkan atribut data-promotionname
    cards.sort((a, b) => {
        return a.dataset.promotionname.localeCompare(b.dataset.promotionname);
    });

    // Hapus semua dulu
    grid.innerHTML = "";

    // Pasang kembali hasil sorting
    cards.forEach(card => grid.appendChild(card));
}


$(document).ready(function () {

    $("#addPromotionForm").on("submit", function (e) {
        e.preventDefault(); // cegah reload

        // Loading state
        const btn = $(this).find('button[type="submit"]');
        const originalText = btn.text();
        btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "/savepromotions",
            type: "POST",
            data: $(this).serialize(),
            success: function (promo) {

                let modal = bootstrap.Modal.getInstance(
                    document.getElementById("AddPromotion")
                );
                modal.hide();                 // ❗ Tutup modal dulu

                appendPromoCard(promo);       // Tambah card
                sortPromoCards();             // Baru sort

                $("#addPromotionForm")[0].reset();
                
                // Restore button
                btn.prop('disabled', false).text(originalText);
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert("Failed to save promotion!");
                
                // Restore button
                btn.prop('disabled', false).text(originalText);
            }
        });

    });

});
function appendPromoCard(promo) {
    let timeHtml = '';
    if (promo.start_time && promo.end_time) {
        // Format time to HH:MM (simple slice if format is HH:MM:SS)
        let start = promo.start_time.substring(0, 5);
        let end = promo.end_time.substring(0, 5);
        timeHtml = `<div class="promo-time" style="font-size: 0.9rem; color: #666; margin-bottom: 10px;">
            <i class="bi bi-clock"></i> ${start} - ${end}
        </div>`;
    }

    // Escape single quotes for HTML attribute usage
    const pricesJson = JSON.stringify(promo.prices || {}).replace(/'/g, "&#39;");
    // We use JSON.stringify for name to handle quotes safely in JS, then escape for HTML
    const nameJson = JSON.stringify(promo.promotionname).replace(/'/g, "&#39;");

    let html = `
        <div class="promo-card" id="promoCard_${promo.id}" data-promotionname="${promo.promotionname}">
            <h5>${promo.promotionname}</h5>
            ${timeHtml}

            <ul class="menu-list">
                ${promo.menus.map(m => `
                    <li class="menu-item">${m.name} — Rp ${new Intl.NumberFormat("id-ID").format(m.price)}</li>
                `).join('')}
            </ul>

            <div class="divider"></div>

            <div class="promo-total">
                <span>Total:</span>
                <span>Rp ${new Intl.NumberFormat("id-ID").format(promo.total)}</span>
            </div>
    `;

    // Jika levelid = 2 (user) atau 3 (superuser)
    if (window.levelid == 2 || window.levelid == 3) {
        html += `
            <form action="/addcart" method="POST" class="promo-actions">
                <input type="hidden" name="_token" value="${window.csrf}">
                <input type="hidden" name="menuid" value="${promo.id}">
                <input type="hidden" name="menuname" value="${promo.promotionname}">
                <input type="hidden" name="promotionid" value="${promo.id}">
                <input type="hidden" name="promotionname" value="${promo.promotionname}">
                <input type="hidden" name="price" value="${promo.total}">
                <button type="submit" class="btn-add-cart">Add to Cart</button>
            </form>
        `;
    }

    html += `<br>`;

    // Jika levelid = 1 (admin) atau 3 (superuser)
    if (window.levelid == 1 || window.levelid == 3) {
        html += `
            <div class="promo-actions">
                <button
                    class="btn-edit"
                    onclick='openDetailPromotion("${promo.id}", ${nameJson}, ${pricesJson}, "${promo.start_time || ''}", "${promo.end_time || ''}")'>
                    Detail
                </button>
            </div>
        `;
    }

    html += `</div>`;

    $(".promo-grid").prepend(html);
}

function openDetailPromotion(promotionId, promotionName, promoPrices) {
    // 🔥 Set promotion name
    document.getElementById('detailPromotionName').value = promotionName;

    // SET VALUE
console.log("promoPrices:", promoPrices); // cek di console

document.querySelectorAll('input[data-menuid]').forEach(input => {
    const menuid = input.getAttribute('data-menuid');

    const value =
        promoPrices[menuid] ??
        promoPrices[Number(menuid)] ??
        "";

    input.value = value;
});


    // SET FORM ACTION
    const form = document.getElementById('detailPromotionForm');
    form.action = `/savepromotion/${promotionName}`;

form.onsubmit = function(e) {
    e.preventDefault();

    // Loading state
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Saving...';

    const formData = new FormData(form);

    fetch(form.action, {
        method: "POST",
        body: formData,
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => res.json())
    .then(data => {

        if (data.error) {
            alert(data.error);
            btn.disabled = false;
            btn.textContent = originalText;
            return;
        }

    const card = document.getElementById(`promoCard_${promotionId}`);
    if (card) {

        // Update nama promo
        card.querySelector('.promo-title').textContent = data.promotionname;

        // Update data attribute
        card.dataset.promotionname = data.promotionname;

        // 🔥 Update daftar menu
        const ul = card.querySelector('.menu-list');
        ul.innerHTML = ""; // kosongkan

        data.menus.forEach(menu => {
            const li = document.createElement("li");
            li.classList.add("menu-item");
            li.textContent = `${menu.name} — Rp ${menu.price.toLocaleString("id-ID")}`;
            ul.appendChild(li);
        });

        // 🔥 Update total
        const totalEl = card.querySelector('.promo-total span:last-child');
        totalEl.textContent = `Rp ${data.total.toLocaleString("id-ID")}`;
        // 🔥 Update tombol detail (biar pakai data terbaru)
        const btnEdit = card.querySelector(".btn-edit");
        if (btnEdit) {
            btnEdit.setAttribute(
                "onclick",
                `openDetailPromotion("${promotionId}", "${data.promotionname}", ${JSON.stringify(data.prices)}, "${data.start_time || ''}", "${data.end_time || ''}")`
                );
        }

    }
    sortPromoCards();

    // Tutup modal
    bootstrap.Modal.getInstance(document.getElementById('DetailPromotion')).hide();
    
    // Restore button
    btn.disabled = false;
    btn.textContent = originalText;
})
.catch(err => {
    console.error(err);
    alert("Gagal mengupdate promo!");
    
    // Restore button
    btn.disabled = false;
    btn.textContent = originalText;
});
};

// DELETE PROMOTION
    document.getElementById('btnDeletePromotion').onclick = function () {

        if (!confirm("Are you sure delete this promotion?")) return;
        
        // Optimistic UI Update - Hapus dulu biar cepat
        const cardId = `promoCard_${promotionId}`;
        const card = document.getElementById(cardId);
        
        if (card) {
            card.remove();
        }

        // Tutup modal langsung
        const modalEl = document.getElementById('DetailPromotion');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        } else {
            $(modalEl).modal('hide');
        }

        // Kirim request di background
        const encodedName = encodeURIComponent(promotionName);

        fetch(`/deletepromotion/${encodedName}`, {
            method: "DELETE",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert("Gagal menghapus promo: " + data.error);
                location.reload(); // Restore state kalau gagal
            }
        })
        .catch(err => {
            console.error("Delete error:", err);
            alert("Gagal menghapus promo! Koneksi error.");
            location.reload(); // Restore state kalau error
        });
    };
    

    const modal = new bootstrap.Modal(document.getElementById('DetailPromotion'));
    modal.show();
}

// =================================== CART ============================================
function check(){
    document.getElementById('selectAll').addEventListener('change', function() {
  const checked = this.checked;
  document.querySelectorAll('.itemCheckbox').forEach(cb => cb.checked = checked);
});
}



function addModal(){
    document.getElementById('formModal').style.display="flex";
}

document.addEventListener("DOMContentLoaded", function () {
    
    const cartCountEl = document.getElementById("Cart");

    // ambil semua form Add to Cart
    document.querySelectorAll(".addcart-form").forEach(form => {
        
        form.addEventListener("submit", async function (e) {
            e.preventDefault(); // cegah reload

            let formData = new FormData(form);

            const response = await fetch("/addcart", {
                method: "POST",
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            const result = await response.json();

            if (result.success) {
                // update UI jumlah cart
                cartCountEl.textContent = result.count;

                // efek kecil biar hidup
                cartCountEl.style.transform = "scale(1.3)";
                setTimeout(() => {
                    cartCountEl.style.transform = "scale(1)";
                }, 150);
            } else {
                alert("Gagal menambah ke keranjang.");
            }
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    
    const cartCountEl = document.getElementById("Cart");

    // ambil semua form Add to Cart
    document.querySelectorAll(".promo-actions").forEach(form => {
        
        form.addEventListener("submit", async function (e) {
            e.preventDefault(); // cegah reload

            let formData = new FormData(form);

            const response = await fetch("/addcart", {
                method: "POST",
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            const result = await response.json();

            if (result.success) {
                // update UI jumlah cart
                cartCountEl.textContent = result.count;

                // efek kecil biar hidup
                cartCountEl.style.transform = "scale(1.3)";
                setTimeout(() => {
                    cartCountEl.style.transform = "scale(1)";
                }, 150);
            } else {
                alert("Gagal menambah ke keranjang.");
            }
        });
    });
});

function updateCartUI(count){
    // Sesuaikan dengan elemen keranjang /
    let cartIcon = document.getElementById("cart_count");

    if(cartIcon){
        cartIcon.textContent = count;
    }
}

// ================================== CHECKOUT =============================================

//   const toggle = document.getElementById('usePointToggle');

//   const discountRow = document.getElementById('discountRow');
//   const pointRow = document.getElementById('pointRow');
//   const finalTotalRow = document.getElementById('finalTotalRow');

//   const pointDiscountText = document.getElementById('pointDiscountText');
//   const finalTotalText = document.getElementById('finalTotalText');
//   const pointUsedInput = document.getElementById('pointUsedInput');

// const subtotal = window.checkoutData.subtotal;
// const maxPoint = window.checkoutData.maxPoint;
// const pointValue = 100;           

//   toggle.addEventListener('change', function () {

//     if (this.checked) {

//       // hitung potongan
//       const discount = maxPoint * pointValue;
//       const finalTotal = subtotal - discount;

//       // tampilkan baris
//       discountRow.style.display = '';
//       pointRow.style.display = '';
//       finalTotalRow.style.display = '';

//       // isi nilai
//       pointDiscountText.innerText =
//         'Rp ' + discount.toLocaleString('id-ID');

//       finalTotalText.innerText =
//         'Rp ' + finalTotal.toLocaleString('id-ID');

//       // kirim ke backend
//       pointUsedInput.value = maxPoint;

//     } else {

//       // sembunyikan lagi
//       discountRow.style.display = 'none';
//       pointRow.style.display = 'none';
//       finalTotalRow.style.display = 'none';

//       // reset nilai
//       pointUsedInput.value = 0;
//     }

//   });

// ================================= Nampil History =======================================
function showInvoiceModal(id) {
    fetch('/detailhistory/' + id)
        .then(res => res.text())
        .then(html => {
            document.getElementById('invoiceContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('invoiceModal')).show();
        })
        .catch(err => {
            document.getElementById('invoiceContent').innerHTML =
                "<div class='p-3 text-danger'>Error loading invoice...</div>";
        });
}


// ================================= USER DATA =============================================

$(document).ready(function () {

    $(".sort-btn").on("click", function (e) {
        e.preventDefault();

        let orderBy = $(this).data("order");
        let sort = $(this).data("sort");

        $.ajax({
            url: "/userdata/search",
            type: "GET",
            data: {
                order_by: orderBy,
                sort: sort
            },
            success: function (res) {

                let grid = $(".user-grid");
                grid.empty();

                res.data.forEach(user => {
                    grid.append(`
                        <div class="user-card">
                            <div class="user-card-header">
                                ${user.levelname}
                            </div>

                            <div class="user-card-body">

                                <div class="info-group">
                                    <div class="info-label">Username</div>
                                    <div class="info-value">${user.username}</div>
                                </div>

                                <div class="info-group">
                                    <div class="info-label">Role</div>
                                    <div class="info-value">${user.rolename}</div>
                                </div>

                                <div class="info-group">
                                    <div class="info-label">Email</div>
                                    <div class="info-value">${user.email}</div>
                                </div>

                                <div class="info-group">
                                    <div class="info-label">Phone Number</div>
                                    <div class="info-value">${user.phonenumber}</div>
                                </div>

                                <div class="user-actions">
                                    <form action="/resetpassword/${user.userid}" method="post" class="d-inline" style="flex:1; min-width:130px;">
                                        <button type="submit" class="btn-reset">Reset Password</button>
                                    </form>

                                    <a href="/deleteuser/${user.userid}" class="btn-delete" style="flex:1; min-width:130px;">
                                        Delete User
                                    </a>
                                </div>

                            </div>
                        </div>
                    `);
                });
            }
        });
    });
});


$(document).ready(function () {

    // Fungsi untuk render ulang grid
    function renderGrid(data) {
        let grid = $(".user-grid");
        grid.empty();

        data.forEach(user => {
            grid.append(`
                <div class="user-card">
                    <div class="user-card-header">${user.levelname}</div>

                    <div class="user-card-body">

                        <div class="info-group">
                            <div class="info-label">Username</div>
                            <div class="info-value">${user.username}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Role</div>
                            <div class="info-value">${user.rolename}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value">${user.email}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Phone Number</div>
                            <div class="info-value">${user.phonenumber}</div>
                        </div>

                        <div class="user-actions">
                            <a href="/resetpassword/${user.userid}" class="btn-reset">Reset Password</a>
                            <a href="/deleteuser/${user.userid}" class="btn-delete">Delete User</a>
                        </div>

                    </div>
                </div>
            `);
        });
    }

    // ================= SEARCH AJAX =====================
    $("#searchForm").on("submit", function (e) {
        e.preventDefault();

        let keyword = $("#searchInput").val();

        $.ajax({
            url: "/userdata/search",
            type: "GET",
            data: { search: keyword },
            success: function (res) {
                renderGrid(res.data);
            }
        });
    });

    // ================= RESET AJAX =====================
    $("#resetBtn").on("click", function () {

        $("#searchInput").val(""); // kosongkan input

        $.ajax({
            url: "/userdata/search",
            type: "GET",
            success: function (res) {
                renderGrid(res.data);
            }
        });
    });

});


// ======================================= COURIER ORDER =================================
function acceptOrder(orderId) {
  fetch('/courier/accept/' + orderId, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
  })
  .then(res => res.json())
  .then(data => {
    if (!data.success) {
      alert(data.message);
      return;
    }
    location.reload();
  });
}

function openproof(orderId) {
  const modal = document.getElementById('deliveryModal');
  const form = document.getElementById('deliveryForm');

  form.action = '/courier/delivered/' + orderId;
  modal.style.display = 'block';
}

function closeproof() {
  document.getElementById('deliveryModal').style.display = 'none';
}

// ================================= MONTHLY REPORT ========================================

document.addEventListener("DOMContentLoaded", () => {
    const filterForm = document.getElementById("filterForm");
    if (!filterForm) return; // cegah error

    filterForm.addEventListener("submit", function(e) {
        e.preventDefault();

        // Redirect manual (supaya pakai /report)
        const params = new URLSearchParams(new FormData(filterForm)).toString();
        window.location.href = "/report?" + params;
    });

    const sortBtn = document.getElementById("sortBtn");
    if (sortBtn) {
        sortBtn.addEventListener("click", function(e) {
            e.preventDefault();

            const sort = this.dataset.sort;
            const params = new URLSearchParams(new FormData(filterForm));
            params.set("sort", sort);

            window.location.href = "/report?" + params.toString();
        });
    }
});



// 🔥 Fungsi AJAX utama
function loadReport(url) {
    fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(res => res.text())
        .then(html => {
            document.getElementById("reportTable").innerHTML = html;
        });
}

// ====================================== DAILY REPORT =============================
