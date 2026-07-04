@extends('layouts.app')
@section('content')

<div class="panel mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <div style="font-size:20px;">Book2Stay</div>
    <div style="font-size:18px;">Edit Booking</div>
  </div>

  <div class="kv mt-3"><label>Guest Name</label><input id="guest"></div>
  <div class="kv"><label>Phone</label><input id="phone"></div>

  <div class="kv">
    <label>Villa Type</label>
    <select id="villa">
      <option value="Deluxe">Deluxe</option>
      <option value="Luxury">Luxury</option>
      <option value="Full Villa">Full Villa</option>
    </select>
  </div>

  <div class="kv"><label>Guests</label><input id="guests" type="number" min="1"></div>
  <div class="kv"><label>Check-in</label><input id="in" type="date"></div>
  <div class="kv"><label>Check-out</label><input id="out" type="date"></div>

  <div class="action-row">
    <button class="btn btn-coffee" id="btnSave" type="button">UPDATE</button>
    <a class="btn btn-outline-mock" href="/booking/{{ $id }}">BACK</a>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const ID = "{{ $id }}";
  const API = "/api/bookings/" + ID;

  async function apiJson(res){
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return await res.json();
    return { message: await res.text() };
  }

  function onlyDate(v){
  if(!v) return '';
  return String(v).substring(0,10);
}


  async function load(){
    const res = await fetch(API);
    const b = await apiJson(res);

    if(!res.ok){
      window.notify(b.message || 'Booking not found', 'error');
      return;
    }

    const guestValue = (b.guest_name || '').trim();
    const phoneValue = (b.phone || '').trim();
    document.getElementById('guest').value = guestValue === 'Guest' ? '' : guestValue;
    document.getElementById('phone').value = phoneValue === '081234567890' ? '' : phoneValue;
    document.getElementById('villa').value = b.villa_type || 'Deluxe';
    document.getElementById('guests').value = b.guests || 1;
    document.getElementById('in').value = onlyDate(b.check_in);
    document.getElementById('out').value = onlyDate(b.check_out);
  }

  document.getElementById('btnSave').addEventListener('click', async () => {
    const payload = {
      guest_name: document.getElementById('guest').value,
      phone: document.getElementById('phone').value,
      villa_type: document.getElementById('villa').value,
      guests: parseInt(document.getElementById('guests').value || '1', 10),
      check_in: document.getElementById('in').value,
      check_out: document.getElementById('out').value,
    };

    const res = await fetch(API, {
      method: 'PUT',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });

    const data = await apiJson(res);

    if(!res.ok){
      window.notify(data.message || 'Update gagal (cek overlap tanggal).', 'error');
      return;
    }

    window.notify('Booking updated', 'success');
    window.location.href = `/booking/${ID}`;
  });

  load();
});
</script>
@endpush
