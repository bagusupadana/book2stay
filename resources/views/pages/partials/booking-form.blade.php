<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Guest Name</label>
    <input id="{{ $prefix }}guest_name" class="form-control" placeholder="guest name">
  </div>
  <div class="col-md-6">
    <label class="form-label">Phone Number</label>
    <input id="{{ $prefix }}phone" class="form-control" placeholder="Phone Number">
  </div>

  <div class="col-md-4">
    <label class="form-label">Check-in</label>
    <input id="{{ $prefix }}check_in" type="date" class="form-control">
  </div>
  <div class="col-md-4">
    <label class="form-label">Check-out</label>
    <input id="{{ $prefix }}check_out" type="date" class="form-control">
  </div>
  <div class="col-md-4">
    <label class="form-label">Guests</label>
    <input id="{{ $prefix }}guests" type="number" min="1" class="form-control" value="2">
  </div>

  <div class="col-md-6">
    <label class="form-label">Room Type</label>
    <select id="{{ $prefix }}room_type" class="form-select">
      <option value="Deluxe">Deluxe</option>
      <option value="Luxury">Luxury</option>
      <option value="Full Villa">Full Villa</option>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Note</label>
    <input class="form-control" placeholder="optional">
  </div>

  <div class="col-12">
    <small class="text-muted">Jika tanggal bentrok untuk room type yang sama, API akan menolak.</small>
  </div>
</div>