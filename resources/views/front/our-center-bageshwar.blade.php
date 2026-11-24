@php
    $center = [
        'slug'    => 'bageshwar',
        'name'    => 'Bageshwar',
        'type'    => 'Eye Care Center',
        'tagline' => 'Specialist eye care, closer to home',
        'intro'   => 'Our Bageshwar center brings the expertise of Shubhanu Eye Hospital to the heart of the hills, so you no longer need to travel far for a trusted eye check-up, diagnosis and follow-up.',
        'image'   => '/assets/front/imgs/gallery/12.jpg',       
        'image2'  => '/assets/front/imgs/gallery/11.jpg',     
        'gallery' => [                                                  
            '/assets/front/imgs/gallery/1.jpg',
            '/assets/front/imgs/gallery/3.jpg',
            '/assets/front/imgs/gallery/4.jpg',
            '/assets/front/imgs/gallery/5.jpg',
            '/assets/front/imgs/gallery/8.jpg',
            '/assets/front/imgs/gallery/7.jpg',
        ],
        'address' => 'Add full address here, Bageshwar, Uttarakhand',   
        'phone'   => '+91 90689 91180',                                 
        'email'   => 'shubhanueyehospital@gmail.com',
        'timings' => [
            ['Monday – Saturday', '10:00 AM – 04:00 PM'],               
            ['Sunday', 'Closed'],                                       
        ],
        'map'     => 'https://www.google.com/maps?q=Shubhanu+Eye+Hospital+Bageshwar&output=embed', 
        'areas'   => ['Bageshwar', 'Garur', 'Kapkot', 'Kanda', 'Baijnath', 'Kausani'],             
        'conditions' => ['Cataract', 'Glaucoma', 'Diabetic Retinopathy', 'Dry Eye', 'Squint', 'Refractive Errors', 'Pediatric Eye Care', 'Retina Care'],
        'services' => [                                               
            ['fa-eye', 'Comprehensive Eye Exam', 'Complete vision and eye health check-up for all ages.'],
            ['fa-circle-half-stroke', 'Cataract Screening', 'Early detection and surgery planning, with surgery at our main hospital.'],
            ['fa-droplet', 'Diabetic Eye Screening', 'Retina checks to catch diabetic changes before they affect vision.'],
            ['fa-bullseye', 'Glaucoma Screening', 'Eye pressure and optic nerve evaluation against silent vision loss.'],
            ['fa-child-reaching', 'Pediatric Eye Care', 'Gentle, child-friendly vision tests and squint evaluation.'],
            ['fa-glasses', 'Spectacles & Eyewear', 'Accurate prescriptions with a wide selection of frames and lenses.'],
        ],
        'doctors' => [                                                  
            [
                'name' => 'Dr. Bhanu Pratap Singh Pangtey', 'role' => 'Chairman',
                'quals' => 'MBBS, MS Ophthalmology, FICO, Vitreo-Retina Fellowship',
                'speciality' => 'Vitreo-Retina', 'exp' => '15+',
                'img' => '/assets/front/imgs/doctors/dr-bhanu-pratap-singh-pangtey.webp',
                'days' => ['Mon', 'Thu'], 'time' => '10 AM – 2 PM',
            ],
            [
                'name' => 'Dr. Shubha Raguram Pangtey', 'role' => 'Chairman',
                'quals' => 'MBBS, MS Ophthalmology, Fellowship in Orbit & Oculoplasty',
                'speciality' => 'Oculoplasty & Pediatric Ophthalmology', 'exp' => '15+',
                'img' => '/assets/front/imgs/doctors/dr-shubha-raguram-pangtey.webp',
                'days' => ['Mon', 'Wed'], 'time' => '10 AM – 2 PM',
            ],
            [
                'name' => 'Dr. Shagun Sood', 'role' => 'Consultant',
                'quals' => 'MBBS, MS Ophthalmology, DNB, FICO',
                'speciality' => 'Cataract, Squint & Pediatric Eye Care', 'exp' => '10+',
                'img' => '/assets/front/imgs/doctors/dr-shagun-sood.webp',
                'days' => ['Mon', 'Tue', 'Fri'], 'time' => '11 AM – 3 PM',
            ],
        ],
        'why' => [
            ['fa-user-doctor', 'Same specialists', 'The doctors you meet in Haldwani also consult here.'],
            ['fa-microscope', 'Modern diagnostics', 'Accurate tests on site, with reports explained clearly.'],
            ['fa-route', 'Seamless referral', 'Surgery and advanced care arranged for you at our main hospital.'],
            ['fa-shield-heart', 'Insurance support', 'Guidance on cashless options with leading insurers.'],
        ],
        'faqs' => [
            ['Do I need an appointment before visiting the Bageshwar center?', 'Appointments are recommended so you are seen without waiting, but walk-ins are welcome during center hours.'],
            ['Can surgery be done at the Bageshwar center?', 'Check-ups, diagnosis and follow-up are done here. If surgery is needed, our team plans it and helps you with admission at our main hospital in Haldwani.'],
            ['Do you accept health insurance?', 'Shubhanu Eye Hospital is empaneled with leading insurers. Our team will guide you on cashless options.'],
            ['What should I bring for my first visit?', 'Bring previous prescriptions, reports, current glasses and a photo ID. Diabetic patients should also bring recent sugar reports.'],
        ],
    ];
    $week = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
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
        <div class="row g-4">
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
                        <span class="ct-dcard__exp"><strong>{{ $d['exp'] }}</strong> yrs</span>
                    </div>
                    <div class="ct-dcard__body">
                        <small>{{ $d['quals'] }}</small>
                        <h3>{{ $d['name'] }}</h3>
                        <div class="ct-dcard__spec"><i class="fa-solid fa-eye"></i> {{ $d['speciality'] }}</div>
                        <div class="ct-dcard__days">
                            <i class="fa-solid fa-calendar-check"></i>
                            @foreach ($d['days'] as $day)
                                <b>{{ $day }}</b>
                            @endforeach
                            <span>{{ $d['time'] }}</span>
                        </div>
                        <a href="javascript:void(0)" class="ct-dcard__btn showBookAppointment">Book with {{ explode(' ', $d['name'])[1] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@php
    $full = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday'];
@endphp
<section class="ct-week">
    <div class="container-fluid">
        <div class="ct-head">
            <span class="ct-tag">Plan your visit</span>
            <h2 class="ct-title">Weekly <em>doctor schedule</em></h2>
            <p class="ct-text">See which doctors are available on each day. Please call to confirm before travelling.</p>
        </div>

        <div class="ct-sched">
            @foreach ($week as $day)
                @php $on = collect($center['doctors'])->filter(fn ($d) => in_array($day, $d['days'])); @endphp
                <div class="ct-sched__row {{ $on->isEmpty() ? 'ct-sched__row--off' : '' }}">
                    <div class="ct-sched__day">
                        <strong>{{ $full[$day] }}</strong>
                        <span>{{ $on->count() }} {{ \Illuminate\Support\Str::plural('doctor', $on->count()) }}</span>
                    </div>
                    <div class="ct-sched__docs">
                        @forelse ($on as $d)
                            <div class="ct-sdoc">
                                <img src="{{ $d['img'] }}" alt="{{ $d['name'] }}" loading="lazy">
                                <div>
                                    <strong>{{ $d['name'] }}</strong>
                                    <span>{{ $d['speciality'] }}</span>
                                    <small><i class="fa-regular fa-clock"></i> {{ $d['time'] }}</small>
                                </div>
                            </div>
                        @empty
                            <span class="ct-sched__none">General eye check-up &amp; optometry only</span>
                        @endforelse
                    </div>
                    <a href="javascript:void(0)" class="ct-sched__book showBookAppointment">Book <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ct-why">
    <div class="container-fluid">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="ct-tag">Why choose us</span>
                <h2 class="ct-title">Hospital-grade care, <em>local convenience</em></h2>
                <p class="ct-text">The {{ $center['name'] }} center is directly connected to our main hospital, so your records, doctors and treatment plan stay with you wherever you go.</p>
                <div class="ct-whygrid">
                    @foreach ($center['why'] as $w)
                        <div class="ct-whyitem">
                            <span><i class="fa-solid {{ $w[0] }}"></i></span>
                            <h3>{{ $w[1] }}</h3>
                            <p>{{ $w[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ct-gallery">
                    @foreach ($center['gallery'] as $g)
                        <figure class="ct-gallery__item"><img src="{{ $g }}" alt="Shubhanu Eye Hospital {{ $center['name'] }}" loading="lazy"></figure>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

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