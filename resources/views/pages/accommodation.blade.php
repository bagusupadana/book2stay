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

<div class="booking-bar availability-bar">
  <div class="booking-field">
    <label>Check-In</label>
    <input id="f_check_in" type="date">
  </div>

  <div class="booking-field">
    <label>Check-Out</label>
    <input id="f_check_out" type="date">
  </div>

  <div class="booking-field guest-picker" style="position:relative;">
    <label>Guest</label>

    <div id="guestDisplay" class="guest-display">
      <span id="guestText">2 Adult(s), 0 Child(ren), 1 Room(s)</span>
    </div>

    <div id="guestDropdown" class="guest-dropdown d-none">
      <div class="row">
        <span>Adult(s)</span>
        <div class="counter">
          <button type="button" data-type="adult" data-op="-">-</button>
          <span id="adultCount">2</span>
          <button type="button" data-type="adult" data-op="+">+</button>
        </div>
      </div>

      <div class="row">
        <span>Child(ren)</span>
        <div class="counter">
          <button type="button" data-type="child" data-op="-">-</button>
          <span id="childCount">0</span>
          <button type="button" data-type="child" data-op="+">+</button>
        </div>
      </div>

      <div class="row" style="margin-bottom:0;">
        <span>Room(s)</span>
        <div class="counter">
          <button type="button" data-type="room" data-op="-">-</button>
          <span id="roomCount">1</span>
          <button type="button" data-type="room" data-op="+">+</button>
        </div>
      </div>
    </div>
  </div>

  <div class="booking-field booking-action">
    <label>&nbsp;</label>
    <button class="btn btn-coffee btn-availability" type="button" id="btnCheck">
      Check Availability
    </button>
  </div>
</div>

<div class="alert alert-danger d-none" id="availErr"></div>

<div class="availability-wrap">
  <div class="availability-left">
    <div class="availability-count" id="availCount">3 rooms available</div>
    <div class="room-list" id="roomList"></div>
  </div>

  <div class="reservation-summary">
    <div class="summary-title">Reservation Summary</div>
    <div class="summary-hotel">Book2Stay</div>
    <div class="summary-items" id="summaryItems"></div>
    <div class="summary-total">
      <span>Total</span>
      <span id="summaryTotal">Rp. 0</span>
    </div>
    <button class="btn btn-coffee summary-btn" type="button" id="btnContinue">Continue Reservation</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const guest = { adult: 2, child: 0, room: 1 };

  const guestDisplay = document.getElementById('guestDisplay');
  const guestDropdown = document.getElementById('guestDropdown');
  const guestText = document.getElementById('guestText');

  const adultCount = document.getElementById('adultCount');
  const childCount = document.getElementById('childCount');
  const roomCount = document.getElementById('roomCount');

  const checkIn = document.getElementById('f_check_in');
  const checkOut = document.getElementById('f_check_out');
  const btnCheck = document.getElementById('btnCheck');

  const errBox = document.getElementById('availErr');
  const availCount = document.getElementById('availCount');
  const roomList = document.getElementById('roomList');

  const summaryItems = document.getElementById('summaryItems');
  const summaryTotal = document.getElementById('summaryTotal');
  const btnContinue = document.getElementById('btnContinue');

  async function apiJson(res){
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return await res.json();
    return { message: await res.text() };
  }

  const rooms = [
    {
      id: 'deluxe',
      villaType: 'Deluxe',
      name: 'Deluxe Room',
      price: 5000000,
      image: 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=1200&q=80',
      desc: 'Natural comfort with tropical ambience.',
      max: '2 pers.max',
      size: '120 m2 / 1291 sq ft',
      bed: 'King size bed(s) x1'
    },
    {
      id: 'luxury',
      villaType: 'Luxury',
      name: 'Luxury Room',
      price: 8500000,
      image: 'https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=1200',
      desc: 'Premium stay with elevated comfort and privacy.',
      max: '4 pers.max',
      size: '180 m2 / 1937 sq ft',
      bed: 'King size bed(s) x1'
    },
    {
      id: 'full-villa',
      villaType: 'Full Villa',
      name: 'Full Villa',
      price: 15000000,
      image: 'https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&w=1200',
      desc: 'Entire villa for family and group getaway.',
      max: '8 pers.max',
      size: '320 m2 / 3444 sq ft',
      bed: 'Multiple bedrooms'
    }
  ];

  const selectedRooms = new Map();

  function showErr(msg) {
    errBox.classList.remove('d-none');
    errBox.textContent = msg;
  }

  function hideErr() {
    errBox.classList.add('d-none');
    errBox.textContent = '';
  }

  function normalizeDate(value) {
    if (!value) return '';
    const raw = String(value).trim();
    const datePart = raw.includes('T') ? raw.split('T')[0] : raw.split(' ')[0];
    return datePart.substring(0, 10);
  }

  function toDate(value) {
    const datePart = normalizeDate(value);
    return datePart ? new Date(datePart + 'T00:00:00') : null;
  }

  function isOverlap(rangeStart, rangeEnd, booking) {
    const bookStart = toDate(booking.from);
    const bookEnd = toDate(booking.to);
    return rangeStart < bookEnd && rangeEnd > bookStart;
  }

  function formatPrice(value) {
    return 'Rp. ' + value.toLocaleString('id-ID');
  }

  function renderGuest() {
    if (guest.adult < 1) guest.adult = 1;
    if (guest.child < 0) guest.child = 0;
    if (guest.room < 1) guest.room = 1;

    adultCount.textContent = guest.adult;
    childCount.textContent = guest.child;
    roomCount.textContent = guest.room;

    guestText.textContent = `${guest.adult} Adult(s), ${guest.child} Child(ren), ${guest.room} Room(s)`;
  }

  function renderSummary() {
    summaryItems.innerHTML = '';
    let total = 0;

    selectedRooms.forEach((room) => {
      total += room.price;

      const row = document.createElement('div');
      row.className = 'summary-item';
      row.innerHTML = `
        <div>
          <div class="summary-name">${room.name}</div>
          <div class="summary-dates">${checkIn.value || '--'} to ${checkOut.value || '--'}</div>
        </div>
        <div class="summary-price">${formatPrice(room.price)}</div>
      `;
      summaryItems.appendChild(row);
    });

    if (!selectedRooms.size) {
      const empty = document.createElement('div');
      empty.className = 'summary-empty';
      empty.textContent = 'No rooms selected yet.';
      summaryItems.appendChild(empty);
    }

    summaryTotal.textContent = formatPrice(total);
  }

  function updateAvailabilityCount(count) {
    const label = count === 1 ? 'room' : 'rooms';
    availCount.textContent = `${count} ${label} available`;
  }

  function toggleRoom(room, button) {
    if (selectedRooms.has(room.id)) {
      selectedRooms.delete(room.id);
      button.innerHTML = '<span class="room-action-plus">+</span>Add Room';
      button.classList.remove('is-active');
    } else {
      selectedRooms.set(room.id, room);
      button.textContent = 'Remove Room';
      button.classList.add('is-active');
    }
    renderSummary();
  }

  function renderRooms(list) {
    roomList.innerHTML = '';
    list.forEach((room) => {
      const card = document.createElement('div');
      card.className = 'room-list-card';
      card.innerHTML = `
        <img src="${room.image}" alt="${room.name}">
        <div class="room-info">
          <div class="room-name">${room.name}</div>
          <div class="room-desc">${room.desc}</div>
          <div class="room-meta">
            <div>${room.max}</div><div class="dot">-</div><div>${room.size}</div>
          </div>
          <div class="room-meta">
            <div>${room.bed}</div>
          </div>
          <div class="room-footer">
            <div class="room-price">${formatPrice(room.price)}</div>
            <button type="button" class="room-action">
              <span class="room-action-plus">+</span>
              Add Room
            </button>
          </div>
        </div>
      `;

      const action = card.querySelector('.room-action');
      if (selectedRooms.has(room.id)) {
        action.textContent = 'Remove Room';
        action.classList.add('is-active');
      } else {
        action.innerHTML = '<span class="room-action-plus">+</span>Add Room';
      }
      action.addEventListener('click', () => toggleRoom(room, action));

      roomList.appendChild(card);
    });

    updateAvailabilityCount(list.length);
  }

  async function filterAvailability() {
    hideErr();

    if (!checkIn.value || !checkOut.value) {
      showErr('Please select Check-In and Check-Out date first.');
      return;
    }

    if (checkOut.value <= checkIn.value) {
      showErr('Check-Out date must be after Check-In date.');
      return;
    }

    let bookings = [];
    try {
      const res = await fetch('/api/bookings');
      const data = await apiJson(res);
      if (!res.ok) {
        showErr(data.message || 'Failed to load availability.');
        return;
      }
      bookings = Array.isArray(data) ? data : [];
    } catch (err) {
      showErr('Failed to load availability.');
      return;
    }

    const rangeStart = toDate(checkIn.value);
    const rangeEnd = toDate(checkOut.value);

    const available = rooms.filter((room) => {
      const roomType = String(room.villaType || '').trim().toLowerCase();
      const overlap = bookings.some((booking) => {
        const bookingType = String(booking.villa_type || '').trim().toLowerCase();
        if (bookingType !== roomType) return false;
        return isOverlap(rangeStart, rangeEnd, {
          from: normalizeDate(booking.check_in),
          to: normalizeDate(booking.check_out)
        });
      });
      return !overlap;
    });

    selectedRooms.forEach((room) => {
      if (!available.some((r) => r.id === room.id)) {
        selectedRooms.delete(room.id);
      }
    });

    renderRooms(available);
    renderSummary();
  }

  guestDisplay.addEventListener('click', () => {
    guestDropdown.classList.toggle('d-none');
  });

  guestDropdown.addEventListener('click', (e) => {
    const btn = e.target.closest('button');
    if (!btn) return;

    const type = btn.dataset.type;
    const op = btn.dataset.op;

    if (op === '+') guest[type] += 1;
    if (op === '-' && guest[type] > 0) guest[type] -= 1;

    renderGuest();
  });

  document.addEventListener('click', (e) => {
    if (!guestDisplay.contains(e.target) && !guestDropdown.contains(e.target)) {
      guestDropdown.classList.add('d-none');
    }
  });

  btnCheck.addEventListener('click', filterAvailability);
  btnContinue.addEventListener('click', async () => {
    hideErr();

    if (!checkIn.value || !checkOut.value) {
      showErr('Please select Check-In and Check-Out date first.');
      return;
    }

    if (checkOut.value <= checkIn.value) {
      showErr('Check-Out date must be after Check-In date.');
      return;
    }

    if (!selectedRooms.size) {
      showErr('Please select a room first.');
      return;
    }

    if (selectedRooms.size > 1) {
      showErr('Please select only one room for now.');
      return;
    }

    const room = Array.from(selectedRooms.values())[0];
    const payload = {
      guest_name: 'Guest',
      phone: '081234567890',
      check_in: checkIn.value,
      check_out: checkOut.value,
      guests: guest.adult + guest.child,
      villa_type: room.villaType
    };

    try {
      const res = await fetch('/api/bookings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await apiJson(res);
      if (!res.ok) {
        showErr(data.message || 'Failed to create booking.');
        return;
      }

      window.location.href = `/booking/${data.id}`;
    } catch (err) {
      showErr('Failed to create booking.');
    }
  });

  renderGuest();
  renderRooms(rooms);
  renderSummary();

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
});
</script>
@endpush
