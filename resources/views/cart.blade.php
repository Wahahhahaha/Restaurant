
<title>Cart — Chick Chi</title>

<style>

  body {
    font-family: 'Inter', sans-serif;
    background-color: var(--beige);
    color: var(--brown);
    line-height: 1.6;
    padding-top: 80px; 
  }

  .main-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px 60px;
  }

  .btn-delete {
    background: none;
    border: none;
    color: #a65a5a;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.2s;
  }

  .btn-delete:hover {
    background: #fff0ed;
    color: #9a4a4a;
  }

}
</style>
</head>
<body>

  <div class="main-container">
    <div class="page-header">
      <h1 class="page-title">Your Cart</h1>
      <a href="/home" class="btn-back">
        <i class="bi bi-arrow-left"></i> Back to Menu
      </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
    <div class="cart-card">
      <form action="/checkout" method="get">
        <table class="cart-table">
          <thead>
            <tr>
              <th>
                <input type="checkbox" id="selectAll" class="table-checkbox">
              </th>
              <th>Menu</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>

         <tbody>
@foreach($cart as $id => $item)
  @php $total = $item['price'] * $item['quantity']; @endphp
  <tr>
    <td>
      <input type="checkbox"
        name="selected[]"
        value="{{ $id }}"
        class="itemCheckbox table-checkbox"
        data-total="{{ $total }}"
        checked>
    </td>

    <td>{{ $item['menuname'] }}</td>
    <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
    <td>{{ $item['quantity'] }}</td>
    <td>Rp {{ number_format($total,0,',','.') }}</td>

    <td>
      <a href="/removecart/{{ $id }}" class="btn-delete">
        Remove
      </a>
    </td>
  </tr>
@endforeach
</tbody>

        </table>

        <div class="cart-summary">
          <div class="summary-text">
            Total:
            <strong id="cartTotalText">Rp 0</strong>
          </div>


          <button type="submit" class="btn-checkout">
            Proceed to Checkout
          </button>
        </div>
      </form>
    </div>
    @else
    <div class="cart-card">
      <div class="alert alert-info">
        Your cart is empty. <a href="/menu" style="color: var(--light-brown); text-decoration: underline;">Browse our menu</a>
      </div>
    </div>
    @endif
  </div>

  <script>
    check();
  </script>

  <script>
    function formatRupiah(num) {
      return 'Rp ' + num.toLocaleString('id-ID');
    }

    function updateCartTotal() {
      let total = 0;

      document.querySelectorAll('.itemCheckbox:checked').forEach(cb => {
        total += parseInt(cb.dataset.total);
      });

      document.getElementById('cartTotalText').innerText = formatRupiah(total);
    }

// select all
document.getElementById('selectAll').addEventListener('change', function () {
  document.querySelectorAll('.itemCheckbox').forEach(cb => {
    cb.checked = this.checked;
  });
  updateCartTotal();
});

// tiap item checkbox
document.querySelectorAll('.itemCheckbox').forEach(cb => {
  cb.addEventListener('change', updateCartTotal);
});

// hitung pertama kali
updateCartTotal();
</script>
