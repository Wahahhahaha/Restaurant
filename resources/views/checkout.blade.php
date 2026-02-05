
  <style>


    body {
      font-family: 'Inter', sans-serif;
      background: var(--beige);
      color: var(--brown);
      line-height: 1.6;
      padding-top: 20px;
      padding-bottom: 60px;
    }

    .main-container {
      max-width: 840px;
      margin: 0 auto;
      padding: 0 20px;
    }


  </style>
</head>
<body>

<div class="main-container">
  <div class="payment-card">
    <h3 class="payment-title">
      <i class="bi bi-receipt"></i> Confirm Order
    </h3>

    <form action="/payment" method="POST">
      @csrf
      @foreach($items as $id => $item)
      <input type="hidden" name="selected[]" value="{{ $id }}">
        <input type="hidden" name="items[{{ $id }}][price]" value="{{ $item['price'] }}">
  <input type="hidden" name="items[{{ $id }}][quantity]" value="{{ $item['quantity'] }}">
  <input type="hidden" name="items[{{ $id }}][menuname]" value="{{ $item['menuname'] }}">
      @endforeach


      <div class="order-summary">
        <table class="payment-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Menu</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            @php $total = 0; @endphp
            @foreach($items as $item)
              @php $subtotal = $item['price'] * $item['quantity']; @endphp
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['menuname'] }}</td>
                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
              </tr>
              @php $total += $subtotal; @endphp
            @endforeach
          </tbody>

<tfoot>
  <!-- SUBTOTAL -->
  <tr>
    <td colspan="4" style="text-align:right;font-weight:600">Subtotal</td>
    <td><strong id="subtotalText">Rp {{ number_format($total,0,',','.') }}</strong></td>
  </tr>

  <!-- POINT -->
  <tr id="pointRow" style="display:none">
    <td colspan="4" style="text-align:right"><h6>Points</h6></td>
    <td><h6 class="text-danger">- <span id="pointDiscountText">Rp 0</span></h6></td>
  </tr>

  <!-- VOUCHER -->
  <tr id="voucherRow" style="display:none">
    <td colspan="4" style="text-align:right"><h6>Voucher</h6></td>
    <td><h6 class="text-danger">- <span id="voucherDiscountText">Rp 0</span></h6></td>
  </tr>

  <!-- TOTAL -->
  <tr id="finalTotalRow" style="display:none">
    <td colspan="4" style="text-align:right;font-weight:600">Total</td>
    <td><strong id="finalTotalText"></strong></td>
  </tr>
</tfoot>


        </table>
      </div>

<div class="form-group">
  <label class="form-label">Delivery Address</label>
<input type="text"
       id="addressInput"
       name="a"
       class="form-input"
       placeholder="Type your delivery address"
       required>

<button type="button"
        class="btn btn-outline mt-2"
        onclick="useMyLocation()">
  Use my current location
</button>

<div id="map"
     style="height:220px;margin-top:10px;border-radius:12px"></div>

<small id="distanceInfo" class="text-muted"></small>
<small id="distanceError" class="text-danger d-none">
  Delivery distance exceeds 15 km
</small>

<input type="hidden" name="lat" id="latInput">
<input type="hidden" name="lng" id="lngInput">
</div>



      <div class="form-group">
        <label class="form-label">Order Note (Optional)</label>
        <input type="text" name="note" class="form-input">
      </div>

      <div class="form-group">
  <label class="form-label d-flex justify-content-between align-items-center">
    <span>Use Points</span>

    <div class="form-check form-switch">
      <input class="form-check-input"
             type="checkbox"
             id="usePointToggle">
    </div>
  </label>



  <div class="mt-2">
    <small>
      Points Available: <strong>{{ $buyerPoint }}</strong><br>
    </small>
  </div>

  <div class="form-group">
  <label class="form-label">Voucher</label>

  <button type="button" class="btn btn-outline" data-bs-toggle="modal" data-bs-target="#voucherModal">
    Choose Voucher
  </button>



  <div class="mt-2">
    <small id="selectedVoucherText">No vouchers selected</small>
  </div>

<input type="hidden" name="voucher_discount" id="voucherDiscountInput" value="0">

  <input type="hidden" name="voucher_id" id="voucherIdInput">
</div>


  <!-- nilai ini yang dikirim ke backend -->
  <input type="hidden" name="point_used" id="pointUsedInput" value="0">
</div>


      <div class="form-group">
        <label class="form-label">Payment Method</label>
        <select name="method" class="form-select" required>
          <option value="Cash">Cash on Delivery</option>
          <option value="QRIS">QRIS (E-Wallet)</option>
          <option value="Card">Credit/Debit Card</option>
        </select>
      </div>

      <button type="submit" class="btn-pay">
        <i class="bi bi-check2-circle"></i> Place Order
      </button>
    </form>
  </div>
</div>

<div class="modal fade" id="voucherModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Choose Voucher</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        @if($userVouchers->count() > 0)
          @foreach($userVouchers as $voucher)
            <div class="voucher-card mb-3 p-3 border rounded">

           <p>Code: <strong>{{ $voucher->code }}</strong></p>

              <p>
                @if($voucher->type == 'AMOUNT')
                  Discount Rp {{ number_format($voucher->value,0,',','.') }}
                @else
                  Discount {{ $voucher->value }}%
                @endif

              </p>

              <small>Min transaction Rp {{ number_format($voucher->min_transaction,0,',','.') }}</small>

              <div class="mt-2">
<button type="button"
  class="btn btn-sm btn-primary"
  onclick="selectVoucher(
    {{ $voucher->voucherid }},
    '{{ $voucher->code }}',
    '{{ strtolower($voucher->type) }}',
    {{ $voucher->value }},
    {{ $voucher->max_discount ?? 0 }},
    {{ $voucher->min_transaction }}
  )">
  Use
</button>
<div class="mt-1 text-danger d-none" id="voucherWarning">
  Your transaction value does not reach the minimum requirement
</div>


              </div>
                </div>
                @endforeach
        @else
          <div class="text-center text-muted">
            You don't have a voucher yet
          </div>
        @endif

      </div>

    </div>
  </div>
</div>


<script
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD6wfXVXo-SBgvFSINgwo_Yf0kX5iIyUJo &libraries=places
    &callback=initMap"
  async defer>
</script>

<script>
let map, marker, autocomplete;
const MAX_DISTANCE_KM = 15;

// lokasi resto
const RESTO_LOCATION = {
  lat: 1.145164,
  lng: 104.016824
};

window.initMap = function () {

  map = new google.maps.Map(document.getElementById("map"), {
    center: RESTO_LOCATION,
    zoom: 13
  });

  marker = new google.maps.Marker({
    map,
    position: RESTO_LOCATION,
    draggable: true
  });

  // ===== AUTOCOMPLETE =====
  const input = document.getElementById("addressInput");

  autocomplete = new google.maps.places.Autocomplete(input);
  autocomplete.addListener("place_changed", () => {
    const place = autocomplete.getPlace();
    if (!place.geometry) return;

    const lat = place.geometry.location.lat();
    const lng = place.geometry.location.lng();

    map.setCenter({ lat, lng });
    marker.setPosition({ lat, lng });
    updateLocation(lat, lng);

    input.value = place.formatted_address;
  });

  // klik map
  map.addListener("click", e => {
    marker.setPosition(e.latLng);
    updateLocation(e.latLng.lat(), e.latLng.lng());
    reverseGeocode(e.latLng.lat(), e.latLng.lng());
  });

  // drag marker
  marker.addListener("dragend", e => {
    updateLocation(e.latLng.lat(), e.latLng.lng());
    reverseGeocode(e.latLng.lat(), e.latLng.lng());
  });

  updateLocation(RESTO_LOCATION.lat, RESTO_LOCATION.lng);
};

// ==========================
// Use my location
// ==========================
function useMyLocation() {
  const btn = document.querySelector('button[onclick="useMyLocation()"]');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Locating...';
  btn.disabled = true;

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        map.setCenter({ lat, lng });
        marker.setPosition({ lat, lng });

        updateLocation(lat, lng);
        reverseGeocode(lat, lng);

        btn.innerHTML = originalText;
        btn.disabled = false;
      },
      (error) => {
        console.error("Error getting location:", error);
        let msg = "Failed to get location.";
        if (error.code == 1) msg = "Location permission denied.";
        if (error.code == 2) msg = "Position unavailable.";
        if (error.code == 3) msg = "Request timed out.";
        alert(msg);
        
        btn.innerHTML = originalText;
        btn.disabled = false;
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
  } else {
    alert("Browser does not support Geolocation.");
    btn.innerHTML = originalText;
    btn.disabled = false;
  }
}

// ==========================
// Update + validasi jarak
// ==========================
function updateLocation(lat, lng) {
  document.getElementById("latInput").value = lat;
  document.getElementById("lngInput").value = lng;

  const distance = calcDistance(
    RESTO_LOCATION.lat,
    RESTO_LOCATION.lng,
    lat,
    lng
  );

  document.getElementById("distanceInfo").innerText =
    `Distance: ${distance.toFixed(2)} km`;

  const error = document.getElementById("distanceError");
  const submitBtn = document.querySelector(".btn-pay");

  if (distance > MAX_DISTANCE_KM) {
    error.classList.remove("d-none");
    submitBtn.disabled = true;
  } else {
    error.classList.add("d-none");
    submitBtn.disabled = false;
  }
}

// ==========================
// Reverse Geocode
// ==========================
function reverseGeocode(lat, lng) {
  const geocoder = new google.maps.Geocoder();
  geocoder.geocode({ location: { lat, lng } }, (results, status) => {
    if (status === "OK" && results[0]) {
      
      // Default fallback
      let finalAddress = results[0].formatted_address;

      try {
        // Custom Format: City, District, Street/Detail
        const components = results[0].address_components;
        let city = '';
        let district = '';
        let street = '';
        let streetNum = '';
        let premise = '';
        let sublocality = '';

        for (const c of components) {
          const t = c.types;
          if (t.includes('administrative_area_level_2')) city = c.long_name;
          if (t.includes('administrative_area_level_3') || t.includes('locality')) {
              // Prioritize level 3 (Kecamatan) if not set or if strictly needed
              if (!district || t.includes('administrative_area_level_3')) district = c.long_name;
          }
          if (t.includes('sublocality') || t.includes('sublocality_level_1')) sublocality = c.long_name;
          if (t.includes('route')) street = c.long_name;
          if (t.includes('street_number')) streetNum = c.long_name;
          if (t.includes('premise') || t.includes('point_of_interest')) premise = c.long_name;
        }

        // Build Parts
        let parts = [];
        if (city) parts.push(city);
        if (district) parts.push(district);
        
        // Detail Part
        let detail = '';
        if (premise) detail += premise + ' ';
        if (street) detail += street;
        if (streetNum) detail += ' No. ' + streetNum;

        // If we miss street info, try to use sublocality or just keep what we have
        if (!detail.trim() && sublocality) {
            detail = sublocality; 
        }
        
        if (detail.trim()) parts.push(detail.trim());

        // Only override if we have at least City and District
        if (city && district && parts.length >= 2) {
            finalAddress = parts.join(', ');
        }
      } catch (e) {
        console.error("Formatting error:", e);
        // Fallback to default is already set
      }

      document.getElementById("addressInput").value = finalAddress;
    } else {
       console.warn("Geocoder failed: " + status);
       document.getElementById("addressInput").value = "Location found (Address not available)";
    }
  });
}

// ==========================
// Haversine
// ==========================
function calcDistance(lat1, lon1, lat2, lon2) {
  const R = 6371;
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;

  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(lat1 * Math.PI / 180) *
    Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLon / 2) ** 2;

  return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}
</script>


<script>
const subtotal = {{ $total }};
const maxPoint = {{ $maxPoint }};
const pointValue = 100;

let pointDiscount = 0;
let voucherDiscount = 0;

// ELEMENT
const pointRow = document.getElementById('pointRow');
const voucherRow = document.getElementById('voucherRow');
const finalTotalRow = document.getElementById('finalTotalRow');

const pointDiscountText = document.getElementById('pointDiscountText');
const voucherDiscountText = document.getElementById('voucherDiscountText');
const finalTotalText = document.getElementById('finalTotalText');

const pointUsedInput = document.getElementById('pointUsedInput');
const voucherDiscountInput = document.getElementById('voucherDiscountInput');

// HITUNG ULANG TOTAL
function recalcTotal() {
  const total = subtotal - pointDiscount - voucherDiscount;
  finalTotalText.innerText = 'Rp ' + total.toLocaleString('id-ID');
  finalTotalRow.style.display = '';
}

// TOGGLE POINT
document.getElementById('usePointToggle').addEventListener('change', function () {
  if (this.checked) {
    pointDiscount = maxPoint * pointValue;
    pointDiscountText.innerText = 'Rp ' + pointDiscount.toLocaleString('id-ID');
    pointUsedInput.value = maxPoint;
    pointRow.style.display = '';
  } else {
    pointDiscount = 0;
    pointUsedInput.value = 0;
    pointRow.style.display = 'none';
  }
  recalcTotal();
});

// PILIH VOUCHER
function selectVoucher(id, code, type, value, maxDiscount, minTransaction) {

  // ❌ BELUM CAPAI MINIMAL
  if (subtotal < minTransaction) {
    document.getElementById('voucherWarning').classList.remove('d-none');
    return;
  }

  // ✅ CAPAI → HILANGKAN WARNING
  document.getElementById('voucherWarning').classList.add('d-none');

  // HITUNG DISKON
  if (type === 'amount') {
    voucherDiscount = value;
  }

  if (type === 'percent') {
    voucherDiscount = Math.floor(subtotal * (value / 100));

    if (maxDiscount > 0) {
      voucherDiscount = Math.min(voucherDiscount, maxDiscount);
    }
  }

  // SET KE FORM
  document.getElementById('voucherIdInput').value = id;
  document.getElementById('voucherDiscountInput').value = voucherDiscount;

  // TAMPILKAN DI TABLE
  document.getElementById('voucherDiscountText').innerText =
    'Rp ' + voucherDiscount.toLocaleString('id-ID');

  document.getElementById('selectedVoucherText').innerText =
    `Voucher selected: ${code}`;

  document.getElementById('voucherRow').style.display = '';

  recalcTotal();

  bootstrap.Modal.getInstance(
    document.getElementById('voucherModal')
  ).hide();
}
</script>
