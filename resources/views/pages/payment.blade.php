@extends('layouts.app')
@section('content')

<div class="payment-wrap">
  <div class="payment-card">
    <div class="payment-title">Payment</div>
    <div class="payment-sub">Complete your payment to confirm the reservation.</div>

    <div class="payment-info">
      <div class="payment-row">
        <span>Booking Code</span>
        <span id="payCode">--</span>
      </div>
      <div class="payment-row">
        <span>Villa Type</span>
        <span id="payVilla">--</span>
      </div>
      <div class="payment-row">
        <span>Check-in</span>
        <span id="payCheckIn">--</span>
      </div>
      <div class="payment-row">
        <span>Check-out</span>
        <span id="payCheckOut">--</span>
      </div>
    </div>

    <div class="payment-method" id="paymentMethodLabel">Payment Method</div>
    <div class="payment-qr d-none" id="paymentQrWrap">
      <canvas id="paymentQr" width="200" height="200"></canvas>
      <div class="payment-note">Scan the QR to complete payment.</div>
    </div>
    <div class="payment-va d-none" id="paymentVaWrap">
      <div class="payment-va-title">Virtual Account Number</div>
      <div class="payment-va-number" id="paymentVaNumber">--</div>
      <div class="payment-note">Use this number in your bank transfer.</div>
    </div>

    <div class="payment-actions">
      <a class="btn btn-cancel-outline" href="{{ route('booking.detail', $id) }}">Cancel Booking</a>
      <a class="btn btn-paid" href="{{ route('home') }}">Paid</a>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const ID = "{{ $id }}";
  const API = "/api/bookings/" + ID;
  const params = new URLSearchParams(window.location.search);
  const method = (params.get('method') || '').toLowerCase();

  const payCode = document.getElementById('payCode');
  const payVilla = document.getElementById('payVilla');
  const payCheckIn = document.getElementById('payCheckIn');
  const payCheckOut = document.getElementById('payCheckOut');
  const paymentMethodLabel = document.getElementById('paymentMethodLabel');
  const paymentQrWrap = document.getElementById('paymentQrWrap');
  const paymentVaWrap = document.getElementById('paymentVaWrap');
  const paymentVaNumber = document.getElementById('paymentVaNumber');

  function onlyDate(v){
    if(!v) return '--';
    return String(v).substring(0,10);
  }

  async function apiJson(res){
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return await res.json();
    return { message: await res.text() };
  }

  function randomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
  }

  function generateVaNumber() {
    const parts = [];
    for (let i = 0; i < 4; i += 1) {
      parts.push(String(randomInt(1000, 9999)));
    }
    return parts.join(' ');
  }

  function generateFakeQr(canvas) {
    const ctx = canvas.getContext('2d');
    const size = canvas.width;
    const cell = 10;
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, size, size);
    ctx.fillStyle = '#111';
    for (let y = 0; y < size; y += cell) {
      for (let x = 0; x < size; x += cell) {
        if (Math.random() > 0.6) ctx.fillRect(x, y, cell, cell);
      }
    }
  }

  function renderMethod() {
    if (method === 'qris') {
      paymentMethodLabel.textContent = 'Payment Method: QRIS';
      paymentQrWrap.classList.remove('d-none');
      paymentVaWrap.classList.add('d-none');
      generateFakeQr(document.getElementById('paymentQr'));
      return;
    }

    paymentMethodLabel.textContent = 'Payment Method: Virtual Account';
    paymentVaWrap.classList.remove('d-none');
    paymentQrWrap.classList.add('d-none');
    paymentVaNumber.textContent = generateVaNumber();
  }

  async function load() {
    const res = await fetch(API);
    const data = await apiJson(res);
    if (!res.ok) return;

    payCode.textContent = data.booking_code || '--';
    payVilla.textContent = data.villa_type || '--';
    payCheckIn.textContent = onlyDate(data.check_in);
    payCheckOut.textContent = onlyDate(data.check_out);
  }

  renderMethod();
  load();
});
</script>
@endpush
