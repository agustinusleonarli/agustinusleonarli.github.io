@extends('layouts.app')

@section('content')
<div class="hero-shell" id="atas">
  <div class="hero-panel">
    @include('partials.header')

    @include('partials.hero')
  </div>
</div>

@include('sections.services')

<section class="work" id="karya" aria-labelledby="karya-judul">
  <div class="wrap">
    <div class="section-head">
      <h2 id="karya-judul">Featured Projects</h2>
    </div>

    @include('projects.ruang-arsitek')

    @include('projects.booking-dashboard')

    @include('projects.water-bill-payment')

    @include('projects.e-ticketing')
  </div>
</section>

@include('sections.skills')

@include('sections.about')

@include('sections.contact')
@endsection
