@extends('layouts.app')
@section('content')

<div class="accom-hero">
  <div class="hero-slider" id="heroSlider">
    <div class="hero-slide is-active" style="background-image:url('https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=1600&q=80')"></div>
    <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1600&q=80')"></div>
    <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1600&q=80')"></div>
  </div>
  <button class="hero-nav hero-prev" type="button" data-dir="-1" aria-label="Previous slide">Prev</button>
  <button class="hero-nav hero-next" type="button" data-dir="1" aria-label="Next slide">Next</button>
  <div class="hero-dots" id="heroDots"></div>
</div>

<div class="booking-detail-wrap">
  <div class="room-booking-card">
    <div class="room-booking-head">
      <div>
        <div class="room-booking-title">Room Booking</div>
        <div class="room-booking-sub">Review your booking details and adjust your stay dates or number of guests at any time.</div>
      </div>
      <div class="room-booking-nights" id="detailNights">1 night(s)</div>
    </div>

    <div class="room-booking-body">
      <div class="room-booking-name" id="detailRoomName">Deluxe Room</div>
      <div class="room-booking-grid">
        <div>
          <div class="room-booking-label">Check-in</div>
          <div id="detailCheckIn">--</div>
        </div>
        <div>
          <div class="room-booking-label">Check-out</div>
          <div id="detailCheckOut">--</div>
        </div>
        <div>
          <div class="room-booking-label">Adult(s)</div>
          <div id="detailAdults">1</div>
        </div>
        <div>
          <div class="room-booking-label">Child(ren)</div>
          <div id="detailChildren">0</div>
        </div>
      </div>
      <div class="room-booking-actions">
        <button class="btn btn-edit" type="button" id="btnEdit">Edit</button>
        <button class="btn btn-delete" type="button" id="btnDelete">Delete</button>
      </div>
    </div>
  </div>

  <div class="booking-detail-lower">
    <div class="guest-info-card">
      <div class="guest-info-title">Guest Information</div>
      <div class="guest-info-sub">Kindly fill in the details below to complete your reservation.</div>

      <div class="guest-info-grid">
        <div>
          <label>Name</label>
          <input type="text" id="guestName">
        </div>
        <div>
          <label>Mobile Phone</label>
          <input type="text" id="guestPhone">
        </div>
      </div>

      <div class="guest-info-row">
        <label>Special Request</label>
        <textarea id="guestRequest" rows="3" placeholder="Optional"></textarea>
      </div>

      <div class="guest-info-row">
        <label>Payment Method</label>
        <select id="paymentMethod">
          <option value="">select-payment-method</option>
          <option value="qris">QRIS</option>
          <option value="va">Virtual Account</option>
        </select>
      </div>

      <div class="guest-info-actions">
        <button class="btn btn-coffee" type="button" id="btnSaveGuest">Proceed to Payment</button>
      </div>
    </div>

    <div class="booking-summary-card">
      <div class="summary-title">Booking Summary</div>
      <div class="summary-hotel">Book2Stay</div>
      <div class="summary-items" id="summaryItems"></div>
      <div class="summary-total">
        <span>Sub total</span>
        <span id="summarySubtotal">Rp. 0</span>
      </div>
      <div class="summary-total">
        <span>Tax &amp; Service</span>
        <span id="summaryTax">Rp. 0</span>
      </div>
      <div class="summary-total total-payable">
        <span>Total Payable</span>
        <span id="summaryTotal">Rp. 0</span>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content edit-modal">
      <div class="modal-header">
        <h5 class="modal-title">Edit Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="edit-grid">
          <div>
            <label>Checkin Date</label>
            <input type="date" id="editCheckIn">
          </div>
          <div>
            <label>Checkout Date</label>
            <input type="date" id="editCheckOut">
          </div>
          <div>
            <label>Guests</label>
            <input type="number" min="1" id="editGuests">
          </div>
          <div>
            <label>Villa Type</label>
            <select id="editVillaType">
              <option value="Deluxe">Deluxe</option>
              <option value="Luxury">Luxury</option>
              <option value="Full Villa">Full Villa</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-coffee" type="button" id="btnSaveEdit">Save changes</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const ID = "{{ $id }}";
  const API = "/api/bookings/" + ID;

  const roomData = {
    'Deluxe': { name: 'Deluxe Room', price: 5000000 },
    'Luxury': { name: 'Luxury Room', price: 8500000 },
    'Full Villa': { name: 'Full Villa', price: 15000000 }
  };

  const detailRoomName = document.getElementById('detailRoomName');
  const detailCheckIn = document.getElementById('detailCheckIn');
  const detailCheckOut = document.getElementById('detailCheckOut');
  const detailAdults = document.getElementById('detailAdults');
  const detailChildren = document.getElementById('detailChildren');
  const detailNights = document.getElementById('detailNights');

  const guestName = document.getElementById('guestName');
  const guestPhone = document.getElementById('guestPhone');

  const summaryItems = document.getElementById('summaryItems');
  const summarySubtotal = document.getElementById('summarySubtotal');
  const summaryTax = document.getElementById('summaryTax');
  const summaryTotal = document.getElementById('summaryTotal');

  const editCheckIn = document.getElementById('editCheckIn');
  const editCheckOut = document.getElementById('editCheckOut');
  const editGuests = document.getElementById('editGuests');
  const editVillaType = document.getElementById('editVillaType');

  async function apiJson(res){
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return await res.json();
    return { message: await res.text() };
  }

  function onlyDate(v){
    if(!v) return '';
    return String(v).substring(0,10);
  }

  function toDate(value) {
    return value ? new Date(value + 'T00:00:00') : null;
  }

  function nightsBetween(checkIn, checkOut) {
    const start = toDate(checkIn);
    const end = toDate(checkOut);
    if (!start || !end) return 0;
    const diff = (end - start) / (1000 * 60 * 60 * 24);
    return Math.max(0, Math.round(diff));
  }

  function formatPrice(value) {
    return 'Rp. ' + value.toLocaleString('id-ID');
  }

  function renderSummary(roomType, checkIn, checkOut) {
    const room = roomData[roomType] || roomData['Deluxe'];
    const nights = nightsBetween(checkIn, checkOut);
    const subtotal = room.price;
    const tax = Math.round(subtotal * 0.16);
    const total = subtotal + tax;

    summaryItems.innerHTML = `
      <div class="summary-item">
        <div>
          <div class="summary-name">${room.name}</div>
          <div class="summary-dates">${checkIn || '--'} to ${checkOut || '--'}</div>
        </div>
        <div class="summary-price">${formatPrice(room.price)}</div>
      </div>
    `;

    summarySubtotal.textContent = formatPrice(subtotal);
    summaryTax.textContent = formatPrice(tax);
    summaryTotal.textContent = formatPrice(total);
    detailNights.textContent = `${nights} night(s)`;
  }

  async function load(){
    const res = await fetch(API);
    const b = await apiJson(res);
    if(!res.ok){
      if (window.notify) window.notify(b.message || 'Not found', 'error');
      return;
    }

    const room = roomData[b.villa_type] || roomData['Deluxe'];
    detailRoomName.textContent = room.name;
    detailCheckIn.textContent = onlyDate(b.check_in) || '--';
    detailCheckOut.textContent = onlyDate(b.check_out) || '--';
    detailAdults.textContent = b.guests || 1;
    detailChildren.textContent = 0;

    guestName.value = b.guest_name === 'Guest' ? '' : (b.guest_name || '');
    guestPhone.value = b.phone === '081234567890' ? '' : (b.phone || '');

    editCheckIn.value = onlyDate(b.check_in);
    editCheckOut.value = onlyDate(b.check_out);
    editGuests.value = b.guests || 1;
    editVillaType.value = b.villa_type || 'Deluxe';

    renderSummary(b.villa_type, onlyDate(b.check_in), onlyDate(b.check_out));
  }

  document.getElementById('btnEdit').addEventListener('click', () => {
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal'));
    modal.show();
  });

  document.getElementById('btnSaveEdit').addEventListener('click', async () => {
    const payload = {
      check_in: editCheckIn.value,
      check_out: editCheckOut.value,
      guests: parseInt(editGuests.value || '1', 10),
      villa_type: editVillaType.value
    };

    if (!payload.check_in || !payload.check_out) {
      if (window.notify) window.notify('Please fill Check-in and Check-out first', 'warning');
      return;
    }

    if (payload.check_out <= payload.check_in) {
      if (window.notify) window.notify('Check-Out must be after Check-In', 'error');
      return;
    }

    const res = await fetch(API, {
      method: 'PUT',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const data = await apiJson(res);
    if (!res.ok) {
      if (window.notify) window.notify(data.message || 'Update failed', 'error');
      return;
    }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal')).hide();
    load();
  });

  document.getElementById('btnDelete').addEventListener('click', async () => {
    if(!confirm('Are you sure want to delete this booking?')) return;

    const res = await fetch(API, { method:'DELETE' });
    const data = await apiJson(res);

    if(!res.ok){
      if (window.notify) window.notify(data.message || 'Delete failed', 'error');
      return;
    }

    if (window.notify) window.notify('Booking deleted', 'success');
    window.location.href = `{{ route('accommodation') }}`;
  });

  document.getElementById('btnSaveGuest').addEventListener('click', async () => {
    const payload = {
      guest_name: guestName.value.trim(),
      phone: guestPhone.value.trim()
    };

    const paymentMethod = document.getElementById('paymentMethod').value;

    if (!payload.guest_name || !payload.phone) {
      if (window.notify) window.notify('Please fill Name and Mobile Phone', 'warning');
      return;
    }

    if (!paymentMethod) {
      if (window.notify) window.notify('Please select a payment method', 'warning');
      return;
    }

    const res = await fetch(API, {
      method: 'PUT',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });

    const data = await apiJson(res);
    if (!res.ok) {
      if (window.notify) window.notify(data.message || 'Update failed', 'error');
      return;
    }

    if (window.notify) window.notify('Guest info saved', 'success');
    window.location.href = `/payment/${ID}?method=${encodeURIComponent(paymentMethod)}`;
  });

  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dotsWrap = document.getElementById('heroDots');
  let activeIndex = 0;
  let sliderTimer = null;

  function renderDots() {
    dotsWrap.innerHTML = '';
    slides.forEach((_, idx) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'hero-dot' + (idx === activeIndex ? ' is-active' : '');
      dot.addEventListener('click', () => {
        showSlide(idx);
        restartSlider();
      });
      dotsWrap.appendChild(dot);
    });
  }

  function showSlide(index) {
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, idx) => {
      slide.classList.toggle('is-active', idx === activeIndex);
    });
    renderDots();
  }

  function restartSlider() {
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => showSlide(activeIndex + 1), 7000);
  }

  document.querySelectorAll('.hero-nav').forEach((btn) => {
    btn.addEventListener('click', () => {
      const dir = parseInt(btn.dataset.dir || '1', 10);
      showSlide(activeIndex + dir);
      restartSlider();
    });
  });

  restartSlider();
  renderDots();
  load();
});
</script>
@endpush
