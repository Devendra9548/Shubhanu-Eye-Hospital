<header class="topbar">
    <div class="container-fluid">
        <div class="row py-1">
            <div class="col-12 col-md-3">
                <div class="logo text-start">
                    <a href="/">
                        <img src="/assets/logo.png" alt="Shubhanu eye Hospital logo" width="255px" class="text-center"
                            fetchpriority="high" loading="eager" decoding="async">
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-9 d-flex align-items-center justify-content-end">
                <div class="social-info social-info-left d-flex">
                    <div class="icon-box me-3">
                        <a href="tel:+919068991180" class="d-flex align-items-center">
                            <div class="left-img">
                                <img src="/assets/front/imgs/smartphone.webp" alt="smartphone" width="100%">
                            </div>
                            <div class="right">
                                <p class="heading">Phone: </p>
                                <p class="">+91 90689 91180</p>
                            </div>
                        </a>
                    </div>
                    <div class="icon-box me-3">
                        <a href="mailto:shubhanueyehospital@gmail.com" class="d-flex align-items-center">
                            <div class="left-img">
                                <img src="/assets/front/imgs/tick.webp" alt="smartphone" width="100%">
                            </div>
                            <div class="right">
                                <p class="heading">Email: </p>
                                <p class="">shubhanueyehospital@gmail.com</p>
                            </div>
                        </a>
                    </div>
                    <div class="icon-box me-3">
                        <a href="/contact-us" class="d-flex align-items-center">
                            <div class="left-img">
                                <img src="/assets/front/imgs/location-pin.webp" alt="smartphone" width="100%">
                            </div>
                            <div class="right">
                                <p class="heading">Address: </p>
                                <p class="">Haldwani, Uttarakhand 263139</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<header class="ds-header">
    <div class="container-fluid">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="col-12 col-md-12 d-flex align-items-center justify-content-between">
                <div class="logo text-start mb-header-logo">
                    <a href="/">
                        <img src="/assets/logo.png" alt="Shubhanu eye Hospital logo" width="255px" class="text-center"
                            fetchpriority="high" loading="eager" decoding="async">
                    </a>
                </div>
                <div class="left-side">
                    <nav class="navb" id="mbnav">
                        <ul class="d-flex justify-content-start align-items-center m-0 p-0" style="list-style:none">
                            <li><a href="{{route('home')}}"
                                    class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                            <li><a href="{{route('about')}}"
                                    class="{{ request()->routeIs('about') ? 'active' : '' }}">About
                                    Us</a></li>
                            <li class="p-menu" id="pmenu">
                                <a href="javascript:void(0)" class="menu-toggle">Ophthalmologist
                                    <i id="uparrow" class="fa-solid fa-chevron-down darrow" style="font-size:12px"></i>
                                </a>
                                <div class="submenu sub-p-1" id="submenu">
                                    <ul class="m-0 p-0" style="list-style:none">
                                        <li><a href="/ophthalmologist/retinal-surgery-injection">Retinal Surgery &amp;
                                                Injection</a></li>
                                        <li><a href="/ophthalmologist/lid-surgery">Lid Surgery</a></li>
                                        <li><a href="/ophthalmologist/orbital-surgery">Orbital Surgery</a></li>
                                        <li><a href="/ophthalmologist/eye-tumors">Eye Tumors</a></li>
                                        <li><a href="/ophthalmologist/watering-eyes">Treatment Of Watering Eyes</a></li>
                                        <li><a href="/ophthalmologist/ocular-emergencies">Ocular Emergencies</a></li>
                                        <li><a href="/ophthalmologist/neuro-ophthalmology">Neuro-Ophthalmology</a></li>
                                        <li><a href="/ophthalmologist/prosthetic-eyes">Artificial / Prosthetic Eyes</a>
                                        </li>
                                        <li><a href="/ophthalmologist/thyroid-eye-disease">Thyroid Eye Disease</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li class="p-menu p-menu-center" id="pmenu"><a href="javascript:void(0)"
                                    class="menu-toggle">Our Centers
                                    <i id="uparrow" class="fa-solid fa-chevron-down darrow"
                                        style="font-size:12px"></i></a>
                                <div class="submenu sub-p-1" id="submenu">
                                    <ul class="m-0 p-0" style="list-style:none">
                                        <li><a href="{{ route('ourCenterAlmora') }}">Almora</a></li>
                                        <li><a href="{{ route('ourCenterBageshwar') }}">Bageshwar</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li><a href="{{route('doctors')}}" class="">Our Doctors</a></li>
                            <li><a href="{{route('contact')}}"
                                    class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
                            <li class="mb-book-an-appointment"><a href="javascript:void(0)" id="showBookAppointment"
                                    class="globalbtn showBookAppointment"><i
                                        class="fa-regular fa-calendar-days me-2"></i> Book an Appointment</a></li>
                        </ul>

                    </nav>
                    <div class="text-end pe-2" id="menuburgar"><a href="javascript:void(0)"><i
                                class="fa-solid fa-bars"></i></a></div>
                    <div id="closeiconmenu" class="text-end"><a href="javascript:void(0)"><i
                                class="fa-solid fa-x"></i></a>
                    </div>
                </div>
                <div class="right-side">
                    <a href="javascript:void(0)" id="showBookAppointment" class="globalbtn showBookAppointment"><i
                            class="fa-regular fa-calendar-days me-2"></i> Book an Appointment</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
document.querySelector("#menuburgar").addEventListener('click', function(event) {
    event.preventDefault();
    document.querySelector("#mbnav").style.display = "block";
    document.querySelector("#closeiconmenu").style.display = "block";
    document.querySelector("#menuburgar").style.display = "none";
});

document.querySelector("#closeiconmenu").addEventListener('click', function(event) {
    event.preventDefault();
    document.querySelector("#mbnav").style.display = "none";
    document.querySelector("#closeiconmenu").style.display = "none";
    document.querySelector("#menuburgar").style.display = "block";
});


document.querySelectorAll(".menu-toggle").forEach(function(toggle) {

    toggle.addEventListener("click", function(e) {
        e.preventDefault();

        const parent = this.parentElement;
        const submenu = parent.querySelector(".submenu");
        const arrow = this.querySelector(".darrow");

        document.querySelectorAll(".p-menu").forEach(function(item) {
            if (item !== parent) {
                item.querySelector(".submenu").style.display = "none";

                const otherArrow = item.querySelector(".darrow");
                if (otherArrow) {
                    otherArrow.classList.remove("drotate");
                }
            }
        });

        if (submenu.style.display === "block") {
            submenu.style.display = "none";
            arrow.classList.remove("drotate");
        } else {
            submenu.style.display = "block";
            arrow.classList.add("drotate");
        }

    });

});
</script>