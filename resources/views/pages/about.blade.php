@extends('layouts.app')

@section('content')
<div class="mt-4">
  <div class="row g-4 align-items-start">
    <div class="col-md-6">
      <img class="img-fluid rounded-4"
           src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80"
           alt="Villa 1">
    </div>
    <div class="col-md-6">
      <p style="font-size:18px; line-height:1.35; max-width:460px; margin: 40px auto 0;">
        Book2Stay is your trusted place to discover and book handpicked villas for a more relaxing comfortable
        and memorable stay. We believe a great trip isn't only about where you go—it's also about where you stay.
        The atmosphere, the service, and the small details matter, because they shape the whole experience.
      </p>
    </div>
  </div>

  <div class="row g-4 align-items-start mt-4">
    <div class="col-md-6 order-md-2">
      <img class="img-fluid rounded-4"
           src="https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1200&q=80"
           alt="Villa 2">
    </div>
    <div class="col-md-6 order-md-1">
      <p style="font-size:18px; line-height:1.35; max-width:420px; margin: 90px auto 0;">
        At Book2Stay, we keep the booking process simple and transparent. Our team is also ready to assist you
        before check-in, during your stay, and even with local recommendations—so you can focus on enjoying your
        time, stress-free.
      </p>
    </div>
  </div>
</div>
@endsection