@php
    $center = [
        'slug'    => 'almora',
        'name'    => 'Almora',
        'type'    => 'Eye Care Center',
        'tagline' => 'Specialist eye care, closer to home',
        'intro'   => 'Our Almora center brings the expertise of Shubhanu Eye Hospital to the heart of the hills, so you no longer need to travel far for a trusted eye check-up, diagnosis and follow-up.',
        'image'   => '/assets/front/imgs/almora/1.jpeg',
        'image2'  => '/assets/front/imgs/almora/8.jpeg',
        'gallery' => [
            '/assets/front/imgs/almora/1.jpeg',
            '/assets/front/imgs/almora/2.jpeg',
            '/assets/front/imgs/almora/3.jpeg',
            '/assets/front/imgs/almora/4.jpeg',
            '/assets/front/imgs/almora/5.jpeg',
            '/assets/front/imgs/almora/6.jpeg',
            '/assets/front/imgs/almora/7.jpeg',
            '/assets/front/imgs/almora/8.jpeg',
        ],
        'address' => 'Link Road, Taxi Stand, In front of Shani Dev Mandir, Kholta, Almora, Uttarakhand',
        'phone'   => '+91 99977 82961',
        'email'   => 'shubhanueyehospital@gmail.com',
        'timings' => [
            ['Monday - Saturday', '10:00 AM - 04:00 PM'],
            ['Sunday', '10:00 AM - 2:00 PM (Half day)'],
        ],
        'map'     => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3469.154091977281!2d79.6585143!3d29.599206499999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39a0b73db8a85299%3A0x41f8fb443e0eedca!2sShubhanu%20Eye%20Hospital%20%7C%20Almora!5e0!3m2!1sen!2sin!4v1796665316749!5m2!1sen!2sin',
        'areas'   => ['Link Road', 'Taxi Stand', 'In front of Shani Dev Mandir', 'Kholta', 'Almora', 'Uttarakhand'],
        'conditions' => ['Cataract', 'Glaucoma', 'Diabetic Retinopathy', 'Dry Eye', 'Squint', 'Refractive Errors', 'Pediatric Eye Care', 'Retina Care'],
        'services' => [
            ['fa-eye', 'Comprehensive Eye Exam', 'Complete vision and eye health check-up for all ages.'],
            ['fa-circle-half-stroke', 'Cataract Surgery & Screening', 'Early detection, surgery planning and treatment by experienced eye surgeons.'],
            ['fa-droplet', 'Diabetic Eye Screening', 'Retina checks to catch diabetic changes before they affect vision.'],
            ['fa-eye-low-vision', 'Refraction (Eye Power Check)', 'Accurate eye power measurement for clear, comfortable vision.'],
            ['fa-bullseye', 'Glaucoma Screening', 'Eye pressure and optic nerve evaluation against silent vision loss.'],
            ['fa-glasses', 'Spectacles & Eyewear', 'Accurate prescriptions with a wide selection of frames and lenses.'],
            ['fa-child-reaching', 'Pediatric Eye Care', 'Gentle, child-friendly vision tests and squint evaluation.'],
        ],
        'doctors' => [
            [
                'name' => 'Dr. Bhanu Pratap Singh Pangtey', 'role' => 'Chairman',
                'quals' => 'MBBS, MS Ophthalmology, FICO, Vitreo-Retina Fellowship',
                'speciality' => 'Vitreo-Retina', 'exp' => '15+',
                'img' => '/assets/front/imgs/doctors/dr-bhanu-pratap-singh-pangtey.webp',
                'days' => ['Mon', 'Thu'], 'time' => '10 AM - 2 PM',
            ],
            [
                'name' => 'Dr. Shubha Raguram Pangtey', 'role' => 'Chairman',
                'quals' => 'MBBS, MS Ophthalmology, Fellowship in Orbit & Oculoplasty',
                'speciality' => 'Oculoplasty & Pediatric Ophthalmology', 'exp' => '15+',
                'img' => '/assets/front/imgs/doctors/dr-shubha-raguram-pangtey.webp',
                'days' => ['Mon', 'Wed'], 'time' => '10 AM - 2 PM',
            ],
            [
                // TODO: client se qualifications, experience, photo aur visiting days/time confirm karke bharein.
                'name' => 'Dr. Jeevan Singh Mapwal', 'role' => 'Eye Surgeon',
                'quals' => null,
                'speciality' => 'Eye Surgery', 'exp' => null,
                'img' => '/assets/front/imgs/doctors/dr-jeevan-singh-mapwal.webp',
                'days' => [], 'time' => null,
            ],
        ],
        'faqs' => [
            ['Do I need an appointment before visiting the Almora center?', 'Appointments are recommended so you are seen without waiting, but walk-ins are welcome during center hours.'],
            ['Can surgery be done at the Almora center?', 'Check-ups, diagnosis and follow-up are done here. If surgery is needed, our team plans it and helps you with admission at our main hospital in Haldwani.'],
            ['Do you accept health insurance?', 'Shubhanu Eye Hospital is empaneled with leading insurers. Our team will guide you on cashless options.'],
            ['What should I bring for my first visit?', 'Bring previous prescriptions, reports, current glasses and a photo ID. Diabetic patients should also bring recent sugar reports.'],
        ],
    ];
@endphp
@extends('templates.front.main')
@section('metainfo')
<title>Eye Hospital in {{ $center['name'] }} | Shubhanu Eye Hospital</title>
<meta name="description" content="Shubhanu Eye Hospital {{ $center['name'] }} center: comprehensive eye exams, cataract and glaucoma screening, diabetic eye care and spectacles by experienced eye specialists.">
<meta name="keywords" content="eye hospital in {{ $center['name'] }}, eye doctor in {{ $center['name'] }}, eye specialist {{ $center['name'] }}, Shubhanu Eye Hospital {{ $center['name'] }}, eye checkup, cataract, glaucoma, diabetic retinopathy, Kumaon eye care">
<meta name="author" content="Shubhanu Eye Hospital">
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Eye Hospital in {{ $center['name'] }} | Shubhanu Eye Hospital" />
<meta property="og:description" content="Specialist eye care in {{ $center['name'] }} by Shubhanu Eye Hospital." />
<meta property="og:url" content="https://shubhanueyehospital.com/centers/{{ $center['slug'] }}" />
<meta property="og:site_name" content="Shubhanu Eye Hospital" />
<meta property="og:image" content="https://shubhanueyehospital.com{{ $center['image'] }}" />
<link rel="canonical" href="https://shubhanueyehospital.com/centers/{{ $center['slug'] }}" />
@endsection
@section('customcss')
<link rel="stylesheet" href="/assets/front/css/our-center.css">
@endsection
@section('body')

<section class="ct-hero">
    <div class="container-fluid">
        <nav class="ct-crumbs" aria-label="breadcrumb">
            <a href="{{ url('/') }}">Home</a><i class="fa-solid fa-chevron-right"></i>
            <a href="{{ url('/about') }}">About Us</a><i class="fa-solid fa-chevron-right"></i>
            <span>{{ $center['name'] }}</span>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="ct-tag"><i class="fa-solid fa-location-dot"></i> {{ $center['type'] }}</span>
                <h1 class="ct-hero__title">Eye Care in <em>{{ $center['name'] }}</em></h1>
                <p class="ct-hero__tag">{{ $center['tagline'] }}</p>
                <p class="ct-text">{{ $center['intro'] }}</p>
                <div class="ct-actions">
                    <a href="javascript:void(0)" class="ct-btn ct-btn--solid showBookAppointment">Book Appointment <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#doctors" class="ct-btn ct-btn--outline">Meet the Doctors</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ct-hero__img">
                    <img src="{{ $center['image'] }}" alt="Shubhanu Eye Hospital {{ $center['name'] }}" loading="eager">
                </div>
            </div>
        </div>

        <div class="ct-bar">
            <div class="ct-bar__item">
                <span class="ct-bar__icon"><i class="fa-solid fa-location-dot"></i></span>
                <div><small>Address</small><p>{{ $center['address'] }}</p></div>
            </div>
            <div class="ct-bar__item">
                <span class="ct-bar__icon"><i class="fa-solid fa-phone"></i></span>
                <div><small>Call us</small><p><a href="tel:{{ preg_replace('/\s+/', '', $center['phone']) }}">{{ $center['phone'] }}</a></p></div>
            </div>
            <div class="ct-bar__item">
                <span class="ct-bar__icon"><i class="fa-solid fa-clock"></i></span>
                <div>
                    <small>Timings</small>
                    @foreach ($center['timings'] as $t)
                        <p><b>{{ $t[0] }}</b> · {{ $t[1] }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<div class="ct-marquee" aria-hidden="true">
    <div class="ct-marquee__track">
        @for ($r = 0; $r < 2; $r++)
            @foreach ($center['conditions'] as $c)
                <span>{{ $c }}</span><i class="fa-solid fa-eye"></i>
            @endforeach
        @endfor
    </div>
</div>

<section class="ct-services">
    <div class="container-fluid">
        <div class="ct-head">
            <span class="ct-tag">What we offer</span>
            <h2 class="ct-title">Services at our <em>{{ $center['name'] }}</em> center</h2>
            <p class="ct-text">Everyday and preventive eye care, with a smooth path to advanced treatment whenever you need it.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ($center['services'] as $s)
                <div class="col-md-6 col-lg-4">
                    <article class="ct-svc">
                        <span class="ct-svc__icon"><i class="fa-solid {{ $s[0] }}"></i></span>
                        <h3>{{ $s[1] }}</h3>
                        <p>{{ $s[2] }}</p>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ct-docs" id="doctors">
    <div class="container-fluid">
        <div class="ct-head ct-head--light">
            <span class="ct-tag ct-tag--gold">Our specialists</span>
            <h2 class="ct-title">Doctors seeing patients in <em>{{ $center['name'] }}</em></h2>
            <p class="ct-text">Experienced ophthalmologists from Shubhanu Eye Hospital, visiting on fixed days.</p>
        </div>

        <div class="ct-docgrid">
            @foreach ($center['doctors'] as $d)
                <article class="ct-dcard">
                    <div class="ct-dcard__photo">
                        <img src="{{ $d['img'] }}" alt="{{ $d['name'] }}" loading="lazy">
                        <span class="ct-dcard__role">{{ $d['role'] }}</span>
                        @if (!empty($d['exp']))
                            <span class="ct-dcard__exp"><strong>{{ $d['exp'] }}</strong> yrs</span>
                        @endif
                    </div>
                    <div class="ct-dcard__body">
                        @if (!empty($d['quals']))
                            <small>{{ $d['quals'] }}</small>
                        @endif
                        <h3>{{ $d['name'] }}</h3>
                        <div class="ct-dcard__spec"><i class="fa-solid fa-eye"></i> {{ $d['speciality'] }}</div>
                        @if (!empty($d['days']))
                            <div class="ct-dcard__days">
                                <i class="fa-solid fa-calendar-check"></i>
                                @foreach ($d['days'] as $day)
                                    <b>{{ $day }}</b>
                                @endforeach
                                <span>{{ $d['time'] }}</span>
                            </div>
                        @endif
                        <a href="javascript:void(0)" class="ct-dcard__btn showBookAppointment">Book with {{ explode(' ', $d['name'])[1] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* ---- Almora gallery: self-contained, overrides our-center.css ---- */
    .ct-galsec {
        padding: 70px 0 !important;
        margin: 0 !important;
    }
    .ct-galsec .ct-head {
        margin-bottom: 36px !important;
    }
    .ct-galsec .ct-gallery {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        grid-auto-rows: auto !important;
        grid-auto-flow: row !important;
        gap: 16px !important;
        column-count: auto !important;
        column-gap: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        align-items: stretch !important;
        justify-content: stretch !important;
    }
    .ct-galsec .ct-gallery::before,
    .ct-galsec .ct-gallery::after,
    .ct-galsec .ct-gallery__item::before,
    .ct-galsec .ct-gallery__item::after {
        content: none !important;
        display: none !important;
    }
    .ct-galsec .ct-gallery__item {
        position: relative !important;
        display: block !important;
        grid-column: auto !important;
        grid-row: auto !important;
        width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        aspect-ratio: 4 / 3 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        border-radius: 14px !important;
        break-inside: auto !important;
        transform: none !important;
    }
    .ct-galsec .ct-gallery__item img {
        position: absolute !important;
        inset: 0 !important;
        display: block !important;
        width: 100% !important;
        height: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        object-fit: cover !important;
        object-position: center !important;
        border-radius: 0 !important;
    }
    .ct-galsec .ct-gallery__item { cursor: zoom-in !important; }

    /* ---- Gallery lightbox (popup) ---- */
    .ctlb {
        position: fixed; inset: 0; z-index: 2147483000;
        display: none; align-items: center; justify-content: center;
        background: rgba(0, 0, 0, .88);
        padding: 56px 64px;
    }
    .ctlb.is-open { display: flex; }
    .ctlb__img {
        max-width: 100%; max-height: 100%;
        object-fit: contain; border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .5);
        user-select: none; -webkit-user-drag: none;
    }
    .ctlb__btn {
        position: absolute; border: 0; cursor: pointer;
        width: 44px; height: 44px; border-radius: 50%;
        background: rgba(255, 255, 255, .16); color: #fff;
        font-size: 22px; line-height: 44px; text-align: center; padding: 0;
        transition: background .2s;
    }
    .ctlb__btn:hover { background: rgba(255, 255, 255, .32); }
    .ctlb__close { top: 14px; right: 14px; }
    .ctlb__prev { left: 14px; top: 50%; transform: translateY(-50%); }
    .ctlb__next { right: 14px; top: 50%; transform: translateY(-50%); }
    .ctlb__count {
        position: absolute; bottom: 16px; left: 0; right: 0;
        text-align: center; color: #fff; font-size: 14px; opacity: .85;
    }
    body.ctlb-lock { overflow: hidden !important; }
    @media (max-width: 575.98px) {
        .ctlb { padding: 60px 8px; }
        .ctlb__prev, .ctlb__next { top: auto; bottom: 10px; transform: none; }
        .ctlb__prev { left: 16px; }
        .ctlb__next { right: 16px; }
        .ctlb__count { bottom: 22px; }
    }
    @media (max-width: 991.98px) {
        .ct-galsec { padding: 50px 0 !important; }
        .ct-galsec .ct-head { margin-bottom: 28px !important; }
        .ct-galsec .ct-gallery {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 12px !important;
        }
    }
    @media (max-width: 575.98px) {
        .ct-galsec { padding: 36px 0 !important; }
        .ct-galsec .ct-head { margin-bottom: 20px !important; }
        .ct-galsec .ct-gallery {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
        }
        .ct-galsec .ct-gallery__item {
            border-radius: 10px !important;
            aspect-ratio: 1 / 1 !important;
        }
    }
</style>
<section class="ct-why ct-galsec">
    <div class="container-fluid">
        <div class="ct-head">
            <span class="ct-tag">Gallery</span>
            <h2 class="ct-title">A look inside our <em>{{ $center['name'] }}</em> center</h2>
        </div>
        <div class="ct-gallery">
            @foreach ($center['gallery'] as $g)
                <figure class="ct-gallery__item"><img src="{{ $g }}" alt="Shubhanu Eye Hospital {{ $center['name'] }}" loading="lazy"></figure>
            @endforeach
        </div>
    </div>
</section>

<div class="ctlb" id="ctLightbox" role="dialog" aria-modal="true" aria-label="Gallery image viewer">
    <button type="button" class="ctlb__btn ctlb__close" aria-label="Close">&times;</button>
    <button type="button" class="ctlb__btn ctlb__prev" aria-label="Previous image">&#10094;</button>
    <img class="ctlb__img" src="" alt="">
    <button type="button" class="ctlb__btn ctlb__next" aria-label="Next image">&#10095;</button>
    <div class="ctlb__count"></div>
</div>
<script>
(function () {
    var gallery = document.querySelector('.ct-galsec .ct-gallery');
    var lb = document.getElementById('ctLightbox');
    if (!gallery || !lb) return;

    var imgs = Array.prototype.slice.call(gallery.querySelectorAll('.ct-gallery__item img'));
    var view = lb.querySelector('.ctlb__img');
    var count = lb.querySelector('.ctlb__count');
    var idx = 0, startX = null;

    function show(i) {
        idx = (i + imgs.length) % imgs.length;
        view.src = imgs[idx].currentSrc || imgs[idx].src;
        view.alt = imgs[idx].alt || '';
        count.textContent = (idx + 1) + ' / ' + imgs.length;
    }
    function open(i) {
        show(i);
        lb.classList.add('is-open');
        document.body.classList.add('ctlb-lock');
    }
    function close() {
        lb.classList.remove('is-open');
        document.body.classList.remove('ctlb-lock');
        view.src = '';
    }

    // Capture phase: our popup opens and any older popup script is skipped (no double popup)
    gallery.addEventListener('click', function (e) {
        var item = e.target.closest('.ct-gallery__item');
        if (!item) return;
        e.preventDefault();
        e.stopPropagation();
        var img = item.querySelector('img');
        open(imgs.indexOf(img));
    }, true);

    lb.querySelector('.ctlb__close').addEventListener('click', close);
    lb.querySelector('.ctlb__prev').addEventListener('click', function (e) { e.stopPropagation(); show(idx - 1); });
    lb.querySelector('.ctlb__next').addEventListener('click', function (e) { e.stopPropagation(); show(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });

    document.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowLeft') show(idx - 1);
        else if (e.key === 'ArrowRight') show(idx + 1);
    });

    // Swipe on mobile
    lb.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) show(dx < 0 ? idx + 1 : idx - 1);
        startX = null;
    }, { passive: true });
})();
</script>

<section class="ct-reach">
    <div class="container-fluid">
        <div class="ct-head">
            <span class="ct-tag">Find us</span>
            <h2 class="ct-title">How to <em>reach us</em></h2>
        </div>
        <div class="ct-reach__box">
            <div class="ct-reach__map">
                <iframe src="{{ $center['map'] }}" title="Shubhanu Eye Hospital {{ $center['name'] }} location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <div class="ct-reach__card">
                <h3>{{ $center['name'] }} Center</h3>
                <p><i class="fa-solid fa-location-dot"></i> {{ $center['address'] }}</p>
                <p><i class="fa-solid fa-phone"></i> {{ $center['phone'] }}</p>
                <p><i class="fa-solid fa-envelope"></i> {{ $center['email'] }}</p>
                <div class="ct-areas">
                    <small>Patients visit us from</small>
                    @foreach ($center['areas'] as $a)<span>{{ $a }}</span>@endforeach
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('Shubhanu Eye Hospital ' . $center['name']) }}" target="_blank" rel="noopener" class="ct-btn ct-btn--solid">Get Directions <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="ct-faq">
    <div class="container-fluid">
        <div class="row g-5">
            <div class="col-lg-4">
                <span class="ct-tag">FAQs</span>
                <h2 class="ct-title">Good to <em>know</em></h2>
                <p class="ct-text">Quick answers about visiting our {{ $center['name'] }} center.</p>
            </div>
            <div class="col-lg-8">
                @foreach ($center['faqs'] as $f)
                    <details class="ct-qa" @if ($loop->first) open @endif>
                        <summary>{{ $f[0] }}<i class="fa-solid fa-plus"></i></summary>
                        <p>{{ $f[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="ct-cta">
    <div class="container-fluid">
        <div class="ct-cta__box">
            <div>
                <span class="ct-eyebrow">Your vision can't wait</span>
                <h2>Visit our {{ $center['name'] }} center</h2>
                <p>Book an appointment and see a specialist without the long journey.</p>
            </div>
            <a href="javascript:void(0)" class="ct-btn ct-btn--light showBookAppointment">Book Appointment <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

@endsection