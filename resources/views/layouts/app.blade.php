<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book2Stay</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/mockup.css') }}?v={{ filemtime(public_path('css/mockup.css')) }}" rel="stylesheet">
</head>
<body
  data-toast-msg="{{ session('toast_msg') ? e(session('toast_msg')) : '' }}"
  data-toast-type="{{ session('toast_type', 'success') ? e(session('toast_type', 'success')) : 'success' }}"
>

<div class="page-frame">
  @if (!isset($hideNavbar) || !$hideNavbar)
<header class="nav-mock">
  <div class="brand">Book2Stay</div>

  <nav class="nav-links">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">ABOUT US</a>
    <a href="{{ route('accommodation') }}" class="{{ request()->routeIs('accommodation') ? 'active' : '' }}">ACCOMMODATION</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">CONTACT US</a>
  </nav>

  <a class="btn btn-coffee" href="{{ route('accommodation') }}">BOOK NOW</a>
</header>
@endif

  <main>
    @yield('content')
  </main>
</div>

<!-- TOAST -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
  <div id="appToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="appToastMsg">Message</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Global notification helper (SAFE)
  window.notify = function(message, type = 'success') {
    const toastEl = document.getElementById('appToast');
    const msgEl = document.getElementById('appToastMsg');
    if (!toastEl || !msgEl) return;

    msgEl.textContent = message;

    toastEl.classList.remove('text-bg-dark', 'text-bg-success', 'text-bg-danger', 'text-bg-warning');
    if (type === 'success') toastEl.classList.add('text-bg-success');
    else if (type === 'error') toastEl.classList.add('text-bg-danger');
    else if (type === 'warning') toastEl.classList.add('text-bg-warning');
    else toastEl.classList.add('text-bg-dark');

    if (window.bootstrap && bootstrap.Toast) {
      bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2800 }).show();
    } else {
      alert(message);
    }
  };

  // Toast dari session (tanpa Blade directive di dalam JS)
  window.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const msg = body.getAttribute('data-toast-msg') || '';
    const type = body.getAttribute('data-toast-type') || 'success';
    if (msg.trim() !== '') {
      window.notify(msg, type);
    }
  });
</script>

@stack('scripts')
</body>
</html>
