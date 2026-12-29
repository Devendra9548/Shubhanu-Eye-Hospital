@extends('templates.front.main')
@section('metainfo')
<title>{{ $page['title'] }} in Haldwani | Shubhanu Eye Hospital</title>
<meta name="description" content="{{ $page['lead'] }}">
<link rel="canonical" href="{{ url('/ophthalmologist/'.$slug) }}">
@endsection
@section('customcss')
<link rel="stylesheet" href="/assets/front/css/ophthalmology.css">
@endsection
@section('body')
@php
  $more = config('ophthalmology_more.'.$slug);
  $img = '/assets/front/imgs/ophtha/'.$slug.'.webp';
  if (!file_exists(public_path($img))) $img = '/assets/front/imgs/11.jpg';
@endphp
<div class="op">
  <section class="op-hero">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-7 op-hero__text">
          <nav class="op-crumb"><a href="{{ url('/') }}">Home</a> / <span>Ophthalmologist</span></nav>
          <h1>{{ $page['title'] }}</h1>
          <p>{{ $page['lead'] }}</p>
          <a href="javascript:void(0)" class="op-btn showBookAppointment">Book Appointment</a>
        </div>
        <div class="col-lg-5">
          <div class="op-iris">
            <img src="{{ $img }}" alt="{{ $page['title'] }}">
          </div>
        </div>
      </div>
    </div>
  </section>

  <nav class="op-tabs" aria-label="Ophthalmology services">
    <div class="container">
      @foreach($pages as $key => $item)
        <a href="{{ url('/ophthalmologist/'.$key) }}" class="{{ $key === $slug ? 'active' : '' }}">{{ $item['title'] }}</a>
      @endforeach
    </div>
  </nav>

  <section class="op-sec">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 op-reveal">
          <div class="op-photo"><img src="/assets/front/imgs/12.jpg" alt="Eye examination" loading="lazy"></div>
        </div>
        <div class="col-lg-6 op-reveal">
          <h2>Understanding {{ $page['title'] }}</h2>
          <p class="op-about">{{ $page['about'] }}</p>
          <p>{{ $more['explain'] }}</p>
        </div>
      </div>
      <h2 class="op-reveal mt-5">Get checked if you notice</h2>
      <ul class="op-signs op-signs--cols">@foreach($page['signs'] as $s)<li>{{ $s }}</li>@endforeach</ul>
    </div>
  </section>

  <section class="op-sec op-lab">
    <div class="container">
      <h2>See how eye problems change your view</h2>
      <p>Pick a condition and move the slider. The eye follows you.</p>
      <div class="row align-items-center g-5">
        <div class="col-lg-4 text-center">
          <svg class="op-eye" viewBox="0 0 200 120" aria-hidden="true">
            <defs><clipPath id="opClip"><path d="M5 60Q100-25 195 60Q100 145 5 60Z"/></clipPath></defs>
            <g clip-path="url(#opClip)">
              <rect width="200" height="120" fill="#fff"/>
              <g id="opIris"><circle cx="100" cy="60" r="36" fill="#24748c"/><circle cx="100" cy="60" r="27" fill="none" stroke="#c9a45c" stroke-width="3" stroke-dasharray="3 4"/><circle class="op-pupil" cx="100" cy="60" r="15" fill="#04141a"/><circle cx="111" cy="49" r="6" fill="#fff"/></g>
              <rect class="op-lid" width="200" height="120" fill="#174f61"/>
            </g>
            <path d="M5 60Q100-25 195 60Q100 145 5 60Z" fill="none" stroke="#c9a45c" stroke-width="3"/>
          </svg>
        </div>
        <div class="col-lg-8">
          <div class="op-sim" id="opSim" data-mode="{{ $more['mode'] }}">
            <img src="/assets/front/imgs/gallery/12.jpg" alt="Sample view" loading="lazy">
            <img class="op-sim__ghost" src="/assets/front/imgs/gallery/12.jpg" alt="">
            <div class="op-sim__mask"></div>
          </div>
          <div class="op-modes">
            @foreach(['normal'=>'Clear','blur'=>'Cataract blur','glaucoma'=>'Glaucoma','floaters'=>'Retina floaters','double'=>'Double vision'] as $k=>$label)
              <button type="button" data-mode="{{ $k }}">{{ $label }}</button>
            @endforeach
          </div>
          <input type="range" id="opRange" min="0" max="100" value="60" aria-label="Severity">
          <small>Illustration only. It is not an eye test or a diagnosis.</small>
        </div>
      </div>
    </div>
  </section>

  <section class="op-sec">
    <div class="container">
      <h2 class="op-reveal">How we help you</h2>
      <ol class="op-steps">
        @foreach([['fa-comments','Listen','We note your symptoms, health history and current medicines.'],['fa-microscope','Examine','Vision, pressure and a detailed eye check, with scans if needed.'],['fa-clipboard-check','Plan','Your options, risks and expected recovery, explained simply.'],['fa-hand-holding-medical','Treat','Medicine, laser, injection or surgery, as your eye needs.'],['fa-calendar-check','Follow up','Reviews until your eye is stable.']] as $st)
          <li class="op-reveal"><i class="fa-solid {{ $st[0] }}"></i><h3>{{ $st[1] }}</h3><p>{{ $st[2] }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  <section class="op-sec op-sec--cream">
    <div class="container">
      <h2 class="op-reveal">Treatments</h2>
      <div class="op-grid">
        @foreach($page['treatments'] as $t)
          <article class="op-card op-reveal"><h3>{{ $t[0] }}</h3><p>{{ $t[1] }}</p></article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="op-sec">
    <div class="container"><div class="row align-items-center g-5">
      <div class="col-lg-6 op-reveal">
        <h2>Care tips for you</h2>
        <ul class="op-signs">@foreach($more['tips'] as $t)<li>{{ $t }}</li>@endforeach</ul>
      </div>
      <div class="col-lg-6 op-reveal"><div class="op-photo"><img src="/assets/front/imgs/1/4.png" alt="Diagnostics at Shubhanu" loading="lazy"></div></div>
    </div></div>
  </section>

  <section class="op-sec">
    <div class="container op-faq">
      <h2>Common questions</h2>
      @foreach($page['faq'] as $f)
        <details><summary>{{ $f[0] }}</summary><p>{{ $f[1] }}</p></details>
      @endforeach
    </div>
  </section>

  <section class="container">
    <div class="op-cta op-reveal">
      <h2>Talk to an eye specialist</h2>
      <a href="javascript:void(0)" class="op-btn showBookAppointment">Book Appointment</a>
    </div>
  </section>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var tab = document.querySelector('.op-tabs a.active');
  if (tab) tab.parentNode.scrollLeft = tab.offsetLeft - 20;
  var sim = document.getElementById('opSim'), range = document.getElementById('opRange');
  var btns = document.querySelectorAll('.op-modes button');
  function setMode(m) {
    sim.dataset.mode = m;
    btns.forEach(function (x) { x.classList.toggle('active', x.dataset.mode === m); });
  }
  btns.forEach(function (x) { x.addEventListener('click', function () { setMode(x.dataset.mode); }); });
  range.addEventListener('input', function () { sim.style.setProperty('--s', range.value / 100); });
  setMode(sim.dataset.mode);
  var iris = document.getElementById('opIris');
  document.addEventListener('pointermove', function (e) {
    var r = iris.ownerSVGElement.getBoundingClientRect();
    var x = Math.max(-35, Math.min(35, (e.clientX - r.left - r.width / 2) / 8));
    var y = Math.max(-14, Math.min(14, (e.clientY - r.top - r.height / 2) / 8));
    iris.setAttribute('transform', 'translate(' + x + ' ' + y + ')');
  });
  if (!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (list) {
    list.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.remove('op-wait'); io.unobserve(e.target); }
    });
  }, { threshold: .15 });
  document.querySelectorAll('.op-reveal').forEach(function (el) { el.classList.add('op-wait'); io.observe(el); });
});
</script>
@endsection
