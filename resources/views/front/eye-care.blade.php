@extends('templates.front.main')
@section('metainfo')
<title>Book Eye Specialist Consultation in Haldwani | Shubhanu Eye Hospital</title>
<meta name="description" content="Book an eye specialist consultation at Shubhanu Eye Hospital. Cataract, LASIK, retina, glaucoma and pediatric eye care in Haldwani, Almora and Bageshwar with cashless insurance support.">
<meta name="keywords" content="book eye appointment Haldwani, eye hospital Haldwani, cataract surgery Haldwani, LASIK Haldwani, retina specialist Haldwani, eye hospital Almora, eye hospital Bageshwar">
<meta name="author" content="Shubhanu Eye Hospital">
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Book Eye Specialist Consultation | Shubhanu Eye Hospital" />
<meta property="og:description" content="Cataract, LASIK, retina, glaucoma and pediatric eye care across Kumaon. Book your appointment today." />
<meta property="og:url" content="https://shubhanueyehospital.com/book-appointment" />
<meta property="og:site_name" content="Shubhanu Eye Hospital" />
<meta property="og:image" content="https://shubhanueyehospital.com/assets/front/imgs/banners/1.webp" />
<link rel="canonical" href="https://shubhanueyehospital.com/book-appointment" />
<style>

    html.sp-lock,
    html.sp-lock body {
      overflow: hidden !important;
    }

    #sp,
    #sp * {
      box-sizing: border-box;
    }

    #sp {
      --sp-bg: #ffffff;
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      height: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      z-index: 2147483000 !important;
      overflow: hidden !important;
      background: transparent;
      /* FIX: failsafe ab MAX_MS (8s) se bada hai */
      animation: sp-failsafe 0s linear 9.5s forwards;
    }

    #sp.sp-out {
      pointer-events: none;
    }

    #sp .sp-lid {
      position: absolute !important;
      left: -5% !important;
      width: 110% !important;
      height: 75% !important;
      margin: 0 !important;
      padding: 0 !important;
      background: var(--sp-bg) !important;
      transition: transform .7s cubic-bezier(.7, 0, .2, 1);
    }

    #sp .sp-lt {
      top: 0 !important;
      border-radius: 0 0 50% 50% / 0 0 30% 30%;
    }

    #sp .sp-lb {
      bottom: 0 !important;
      border-radius: 50% 50% 0 0 / 30% 30% 0 0;
    }

    #sp svg {
      position: absolute !important;
      left: 50% !important;
      top: 50% !important;
      width: min(44vw, 240px) !important;
      max-width: none !important;
      height: auto !important;
      margin: 0 !important;
      padding: 0 !important;
      display: block;
      transform: translate(-50%, -50%);
      overflow: visible;
      transition: transform .45s ease-in, opacity .35s ease-in;
    }

    #sp .sp-d {
      fill: none;
      stroke: #fff;
      stroke-dasharray: 1 1;
      stroke-dashoffset: 1;
      animation: sp-draw .7s cubic-bezier(.65, 0, .35, 1) forwards;
    }

    #sp .sp-d-s {
      animation-delay: .1s;
    }

    #sp .sp-d-lidT,
    #sp .sp-d-lidB {
      animation-delay: .55s;
      animation-duration: .65s;
    }

    #sp .sp-d-arcT,
    #sp .sp-d-arcB {
      animation-delay: .95s;
      animation-duration: .45s;
    }

    #sp .sp-ray {
      opacity: 0;
      transform-box: view-box;
      transform-origin: 50% 50%;
      transform: scale(.72);
      animation: sp-ray .42s cubic-bezier(.3, 1.5, .5, 1) forwards, sp-glow 1.6s ease-in-out infinite;
    }

    #sp .sp-r1 { --d: 1.2s; }
    #sp .sp-r2 { --d: 1.26s; }
    #sp .sp-r3 { --d: 1.32s; }
    #sp .sp-r4 { --d: 1.38s; }
    #sp .sp-r5 { --d: 1.44s; }
    #sp .sp-r6 { --d: 1.5s; }

    #sp .sp-ray {
      animation-delay: var(--d), calc(var(--d) + .8s);
    }

    #sp.sp-out svg {
      transform: translate(-50%, -50%) scale(1.1);
      opacity: 0;
    }

    #sp.sp-out .sp-lt {
      transform: translateY(-102%);
      transition-delay: .18s;
    }

    #sp.sp-out .sp-lb {
      transform: translateY(102%);
      transition-delay: .18s;
    }

    @keyframes sp-draw {
      to { stroke-dashoffset: 0; }
    }

    @keyframes sp-ray {
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes sp-glow {
      50% { opacity: .45; }
    }

    @keyframes sp-failsafe {
      to { visibility: hidden; }
    }

    @media (prefers-reduced-motion: reduce) {
      #sp * {
        animation: none !important;
        transition: none !important;
      }
      #sp .sp-d { stroke-dashoffset: 0; }
      #sp .sp-ray { opacity: 1; transform: none; }
    }

</style>
@endsection

@section('customcss')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="/assets/front/css/eye-care.css">
<style>
    #lp-topbar {
        display: block !important;
        transition: transform 0.35s ease, opacity 0.35s ease, visibility 0.35s;
        will-change: transform, opacity;
    }

    #lp-topbar.lp-topbar-hidden {
        transform: translateY(-100%);
        opacity: 0;
        display: none !important;
        pointer-events: none;
    }
    .lp button{
        color: #fff;
        font-size: 18px !important;
    }
    .lp .back-btn{
        background: #000 !important;
    }
    .lp .btn-directions:hover{
        color: #fff !important;
    }
    .lp-arrows--c{
        display: none !important;
    }
    .lp .btn-dr-shubha{
        color: #24748c !important;
    }
</style>
@endsection

@section('body')

<div id="sp" aria-hidden="true">
    <div class="sp-lid sp-lt"></div>
    <div class="sp-lid sp-lb"></div>
    <svg viewBox="0 0 979 875" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <mask id="sp-m-s" maskUnits="userSpaceOnUse" x="-60" y="-60" width="1100" height="1000">
          <path class="sp-d sp-d-s"
            d="M514 176L484 179L469 180L449 183L429 188L409 195L389 205L369 219L350 237L337 257L328 277L325 297L325 317L328 337L336 357L349 377L367 395L387 409L407 418L427 425L447 429L467 432L487 434L507 435L527 438L547 443L567 450L587 461L607 476L625 494L637 514L645 534L648 554L648 574L644 594L635 614L622 634L603 652L583 665L563 675L543 682L523 687L503 690L487 692L481 693L451 697"
            pathLength="1" stroke-width="84" />
        </mask>
        <mask id="sp-m-lidT" maskUnits="userSpaceOnUse" x="-60" y="-60" width="1100" height="1000">
          <path class="sp-d sp-d-lidT"
            d="M508 187L540 187L549 187L562 188L575 190L589 193L602 197L615 202L629 206L642 212L655 218L669 225L682 232L695 240L709 249L722 259L735 270L749 281L762 291L775 302L789 312L802 323L815 333L829 344L842 355L855 365L869 376L882 387L895 398L908 409L919 421L924 434L924 447L917 460L906 472L893 482L879 493L866 503L853 514L839 524L826 535L813 546L800 556L790 564L783 569L758 589"
            pathLength="1" stroke-width="90" />
        </mask>
        <mask id="sp-m-lidB" maskUnits="userSpaceOnUse" x="-60" y="-60" width="1100" height="1000">
          <path class="sp-d sp-d-lidB"
            d="M454 699L424 691L415 688L402 685L389 682L375 679L362 675L349 670L335 665L322 658L309 652L295 644L282 636L269 627L255 617L242 607L229 596L215 585L202 575L189 564L175 553L162 542L149 532L135 521L122 511L109 501L95 490L82 480L69 468L59 456L53 443L54 430L62 417L73 406L86 395L99 385L113 374L126 363L139 353L153 342L166 331L179 321L189 313L195 309L221 290"
            pathLength="1" stroke-width="87" />
        </mask>
        <mask id="sp-m-arcT" maskUnits="userSpaceOnUse" x="-60" y="-60" width="1100" height="1000">
          <path class="sp-d sp-d-arcT"
            d="M432 289L464 287L468 287L471 287L476 287L481 287L486 287L491 287L497 287L502 287L507 288L513 288L518 289L523 289L529 290L534 291L539 292L545 294L550 295L555 297L561 298L566 300L571 302L577 304L582 306L587 309L593 312L598 315L603 318L609 321L614 325L619 329L625 334L630 339L635 344L640 349L644 354L648 359L652 365L656 370L659 375L662 381L664 386L666 391L668 397L670 402L671 407L673 412L674 416L675 419L677 426L686 457"
            pathLength="1" stroke-width="89" />
        </mask>
        <mask id="sp-m-arcB" maskUnits="userSpaceOnUse" x="-60" y="-60" width="1100" height="1000">
          <path class="sp-d sp-d-arcB"
            d="M514 593L484 589L480 589L477 589L472 588L467 587L462 587L457 586L451 585L446 585L441 584L435 583L430 581L425 580L419 578L414 577L409 575L403 573L398 571L393 569L387 566L382 563L377 561L371 557L366 554L361 550L355 546L350 542L345 538L340 533L335 528L331 523L326 518L322 513L319 507L315 502L312 497L310 491L307 486L305 481L303 475L301 470L299 465L298 461L297 457L294 450L283 421"
            pathLength="1" stroke-width="85" />
        </mask>
      </defs>
      <g fill="#959799">
        <path class="sp-ray sp-r1"
          d="M486.8 116.1C480.3 115.3 478.5 114.7 474.9 112.4C469.9 109.1 466.6 104.8 465.1 99.7C464.2 96.4 464.2 26.1 465.1 22.5C466.5 16.9 469.4 12.9 473.7 10.7C476.8 9.1 478.7 7.7 479.1 6.8C479.7 5.4 495.9 5.6 496.7 7.0C497.0 7.5 498.4 8.7 499.8 9.6C504.2 12.6 507.6 16.7 510.1 22.0C511.2 24.3 512.0 92.8 511.0 98.3C509.2 108.2 496.7 117.4 486.8 116.1Z" />
        <path class="sp-ray sp-r2"
          d="M749.8 214.5C738.3 212.3 732.6 206.2 731.3 194.7C730.1 184.5 730.6 183.9 762.7 156.6C773.6 147.4 783.7 138.7 785.2 137.3C796.3 127.2 806.0 123.2 815.5 124.8C832.0 127.6 838.8 144.3 828.9 157.5C826.9 160.2 824.4 162.5 803.0 180.8C793.0 189.4 782.6 198.5 779.9 201.1C767.6 212.8 759.5 216.4 749.8 214.5Z" />
        <path class="sp-ray sp-r3"
          d="M805.5 750.1C805.1 750.1 804.0 749.8 803.0 749.6C798.2 748.7 793.0 745.0 781.1 734.4C778.0 731.6 771.3 725.9 766.3 721.6C736.5 696.6 732.7 692.4 731.5 683.9C731.2 682.1 730.7 679.7 730.5 678.6C728.1 669.5 741.2 659.0 753.8 659.8C762.1 660.3 767.6 663.3 780.2 674.3C782.2 676.1 790.7 683.4 799.2 690.5C831.0 717.5 831.0 717.5 832.0 725.2C833.8 739.6 819.6 752.9 805.5 750.1Z" />
        <path class="sp-ray sp-r4"
          d="M478.7 868.6C478.7 868.0 477.2 866.7 474.5 864.9C464.3 858.3 464.0 856.2 464.0 809.2C464.0 795.8 463.9 783.3 463.9 781.3C463.6 757.7 497.4 750.7 508.1 772.2C510.7 777.3 510.5 774.3 510.5 814.5C510.5 855.7 510.8 852.2 507.0 857.9C504.7 861.4 502.8 863.4 499.5 865.7C497.9 866.8 496.9 867.7 496.8 868.2C496.6 869.2 478.7 869.5 478.7 868.6Z" />
        <path class="sp-ray sp-r5"
          d="M162.8 750.2C161.5 749.8 159.2 749.0 157.6 748.5C141.6 743.5 136.1 725.9 147.2 714.6C149.1 712.6 164.4 699.7 172.3 693.4C175.3 691.0 183.5 684.1 190.4 678.1C206.6 664.1 209.6 662.1 216.5 660.5C234.1 656.4 250.4 673.8 243.2 688.9C241.6 692.2 240.0 693.8 229.7 702.6C224.7 707.0 219.9 711.1 219.0 711.8C202.8 725.8 187.5 739.1 185.0 741.5C176.4 749.6 169.3 752.4 162.8 750.2Z" />
        <path class="sp-ray sp-r6"
          d="M217.1 215.0C214.2 214.5 210.2 213.1 208.5 212.0C202.2 208.0 151.8 164.6 145.6 157.9C131.9 143.0 149.2 119.7 169.8 125.2C176.1 126.8 176.0 126.7 206.1 152.7C219.6 164.3 232.3 175.1 234.3 176.6C245.4 185.1 246.9 191.4 240.7 203.5C236.5 211.8 226.5 216.7 217.1 215.0Z" />
        <path mask="url(#sp-m-arcT)"
          d="M672.3 458.8C664.4 457.3 657.4 453.0 654.3 447.7C651.8 443.3 651.4 441.7 650.2 429.8C647.6 405.7 640.5 387.2 627.5 371.3C626.4 370.0 624.1 367.1 622.5 365.0C616.4 357.1 614.1 354.9 601.4 345.1C587.1 333.9 573.2 326.2 558.7 321.2C556.0 320.3 514.9 310.6 511.3 310.0C508.6 309.6 492.3 309.6 490.3 310.0C489.5 310.2 485.7 310.5 481.8 310.7C478.0 310.9 473.6 311.1 472.1 311.3C464.7 311.9 455.7 310.9 451.5 309.0C435.0 301.5 431.8 281.8 445.3 270.8C450.7 266.3 456.8 264.8 471.2 264.3C475.9 264.2 481.0 263.9 482.3 263.7C483.9 263.5 485.7 263.5 487.2 263.7C488.4 263.9 494.4 264.1 500.3 264.3C511.3 264.6 518.0 265.2 525.0 266.3C527.1 266.7 530.0 267.1 531.3 267.2C538.8 267.9 566.5 275.5 582.5 281.4C593.2 285.3 620.3 299.5 629.7 306.1C652.7 322.3 673.6 345.1 685.6 367.0C693.1 380.6 695.6 387.6 702.0 412.5C704.1 420.7 705.2 434.2 704.2 439.1C701.5 452.2 686.4 461.5 672.3 458.8Z" />
        <path mask="url(#sp-m-arcB)"
          d="M472.8 611.8C447.0 609.6 440.6 608.7 426.9 605.2C422.3 604.0 417.4 602.8 416.0 602.5C407.9 600.8 392.3 594.9 376.5 587.6C363.7 581.7 342.4 567.6 329.0 556.1C327.1 554.5 324.5 552.4 323.4 551.5C315.6 545.6 298.0 523.5 290.1 509.7C280.5 493.0 273.7 471.8 271.7 452.2C271.1 446.0 271.0 445.9 269.8 444.1C267.8 441.0 268.0 438.8 270.7 434.6C280.0 420.3 303.6 418.7 316.5 431.5C319.9 435.0 320.6 436.9 323.0 450.5C325.3 463.8 326.1 467.1 328.9 474.5C332.8 485.0 340.6 498.8 346.5 505.8C347.8 507.3 350.2 510.2 351.9 512.4C361.9 524.8 386.1 542.6 401.2 548.5C403.4 549.4 406.4 550.7 407.8 551.4C425.9 560.5 459.1 567.3 485.2 567.3C500.5 567.4 510.2 573.4 513.4 584.9C516.2 595.1 509.0 607.3 498.3 610.5C493.9 611.8 480.9 612.5 472.8 611.8Z" />
      </g>
      <g fill="#25708D">
        <path mask="url(#sp-m-s)"
          d="M483.7 713.1C483.2 713.1 481.7 712.8 480.3 712.6C456.0 709.1 452.1 681.5 474.9 673.6C479.1 672.2 481.2 671.9 491.5 671.7C515.0 671.0 532.4 667.5 554.7 658.8C565.6 654.6 577.6 647.4 592.2 636.5C611.9 621.8 627.3 590.5 627.3 565.6C627.3 550.6 627.0 548.9 621.1 533.3C614.0 514.5 611.7 510.8 598.8 497.7C584.6 483.2 577.9 478.9 551.3 466.8C544.9 463.9 528.9 459.1 522.6 458.2C520.7 457.9 516.0 457.1 512.2 456.5C502.7 454.9 499.1 454.7 490.2 454.9C484.4 455.0 481.3 455.0 477.5 454.6C474.8 454.3 470.1 453.9 467.2 453.8C464.2 453.7 460.2 453.5 458.2 453.3C456.1 453.1 452.6 452.9 450.3 452.7C435.6 451.5 409.0 444.0 390.0 435.7C385.7 433.8 371.3 426.4 367.0 423.8C357.1 418.0 339.1 403.2 332.4 395.4C315.9 376.3 309.7 365.2 304.4 345.1C301.0 332.4 299.8 326.2 299.0 316.0C298.8 313.6 298.4 311.4 298.0 310.2C297.1 307.7 297.1 303.8 297.8 297.6C298.7 290.4 299.3 287.6 303.6 271.5C308.5 253.1 319.8 234.8 337.8 216.4C340.0 214.1 352.0 204.3 359.3 198.8C364.7 194.6 392.7 178.9 398.8 176.5C400.8 175.7 404.1 174.4 406.0 173.6C412.6 170.8 422.0 167.8 428.5 166.3C436.0 164.6 459.5 160.6 463.5 160.3C465.9 160.2 470.1 159.8 472.8 159.5C498.1 157.0 511.3 164.1 511.3 180.2C511.3 187.3 509.2 191.2 502.9 195.3C496.2 199.7 493.8 200.3 480.8 200.7C474.2 200.8 469.4 201.1 467.5 201.5C465.8 201.7 462.1 202.2 459.2 202.5C450.7 203.4 448.8 203.8 432.3 208.7C404.3 217.0 378.0 235.8 363.2 258.0C339.2 294.0 343.8 340.7 374.3 371.4C397.6 394.8 424.1 406.9 463.8 412.2C478.5 414.1 480.9 414.3 490.0 414.3C497.7 414.3 504.7 414.7 515.7 415.7C522.4 416.3 528.9 417.3 537.5 419.2C552.3 422.5 553.7 422.9 567.2 427.8C571.0 429.3 575.5 430.8 577.2 431.4C598.7 438.1 631.0 461.7 646.2 481.7C665.1 506.5 674.4 528.6 676.0 552.5C676.7 563.0 676.7 563.4 676.2 567.2C675.9 569.2 675.4 573.2 675.2 576.2C673.7 590.8 670.0 604.6 664.8 614.2C662.2 619.1 655.6 630.1 652.9 634.1C647.1 642.8 626.1 663.7 616.0 670.8C604.3 679.2 602.5 680.4 600.1 681.8C596.9 683.7 556.1 701.6 550.5 703.5C543.9 705.9 520.6 710.6 513.6 711.0C510.8 711.2 505.8 711.7 502.6 712.2C497.2 713.0 486.0 713.6 483.7 713.1Z" />
        <path mask="url(#sp-m-lidT)"
          d="M778.8 591.1C764.1 588.7 754.3 575.6 759.3 564.8C762.1 558.8 766.5 554.5 780.0 544.8C790.2 537.4 810.2 521.9 820.0 513.6C823.6 510.6 831.1 504.6 836.7 500.2C842.3 495.8 850.1 489.6 854.2 486.4C858.2 483.2 866.6 476.6 872.8 471.7C879.1 466.9 888.7 459.1 894.3 454.5C899.9 449.9 905.6 445.3 906.9 444.4C913.6 439.5 913.8 439.8 880.0 413.5C867.4 403.6 850.5 390.2 842.7 383.8C839.3 381.1 830.8 374.2 823.9 368.7C816.9 363.1 809.5 357.1 807.4 355.3C805.2 353.6 801.6 350.7 799.3 349.1C797.0 347.4 794.1 345.2 792.8 344.1C787.8 339.9 777.9 331.9 772.1 327.4C768.8 324.8 764.1 321.1 761.7 319.0C759.2 317.0 754.5 313.2 751.1 310.6C736.7 299.6 731.5 295.6 724.8 290.2C718.1 284.7 697.3 268.1 693.2 265.0C676.2 252.0 643.7 234.1 624.5 227.3C576.5 210.1 571.1 208.6 538.2 204.2C518.0 201.4 518.6 201.9 522.5 193.7C523.8 191.0 524.9 187.9 525.4 186.2C525.8 184.5 526.5 182.3 527.0 181.3C528.7 177.9 528.7 176.9 526.2 170.3C523.5 163.2 525.0 162.1 534.8 163.7C536.1 163.9 539.1 164.2 541.5 164.3C544.0 164.5 546.8 164.9 547.9 165.2C549.1 165.4 552.0 166.0 554.4 166.4C574.7 169.5 627.7 183.5 641.7 189.5C643.6 190.3 647.9 192.1 651.2 193.4C683.0 206.7 721.5 228.8 735.7 241.9C737.0 243.2 751.1 254.4 766.8 266.8C782.6 279.3 807.4 299.0 822.0 310.7C836.6 322.3 851.0 333.7 854.0 336.0C860.9 341.2 891.5 365.8 894.3 368.4C895.4 369.5 898.4 371.8 900.8 373.7C905.3 377.0 906.4 377.9 913.0 383.9C919.9 389.9 930.8 398.7 934.7 401.2C936.8 402.6 941.3 406.0 944.7 408.7C948.1 411.4 952.5 414.7 954.5 416.2C973.2 429.4 977.2 439.8 967.9 451.0C965.6 453.7 893.2 511.7 867.2 531.6C864.4 533.7 858.8 538.2 854.7 541.5C850.5 544.8 845.3 549.0 843.0 550.7C840.7 552.5 829.5 561.4 818.2 570.5C796.0 588.2 794.7 589.1 789.3 590.5C787.2 591.0 780.7 591.4 778.8 591.1Z" />
        <path mask="url(#sp-m-lidB)"
          d="M440.0 713.3C438.8 713.1 433.0 712.4 427.2 711.6C421.3 710.9 415.4 710.1 414.0 709.8C408.8 708.7 372.3 699.9 368.7 698.8C366.6 698.2 362.2 696.9 359.0 696.0C342.4 691.3 333.1 687.5 310.0 676.1C273.8 658.1 260.7 649.9 234.5 629.0C230.5 625.8 221.6 618.7 214.7 613.4C207.9 608.0 200.3 601.9 197.9 599.8C192.5 595.0 186.1 589.9 182.3 587.3C180.8 586.3 178.5 584.5 177.2 583.4C176.0 582.2 171.7 578.7 167.7 575.5C163.8 572.3 158.3 567.8 155.7 565.5C148.5 559.2 112.0 530.1 105.4 525.4C98.9 520.7 90.3 514.1 80.2 505.8C66.7 494.9 30.8 466.4 24.0 461.3C16.4 455.6 12.5 452.1 9.6 448.3C8.4 446.7 7.3 445.6 6.8 445.5C5.5 445.1 5.5 436.9 6.8 436.5C7.4 436.4 8.2 435.3 9.7 432.9C12.8 427.9 15.0 425.9 35.8 409.1C56.0 393.0 56.6 392.4 73.3 379.5C83.2 371.8 133.7 331.4 143.5 323.3C145.5 321.6 153.1 315.5 160.3 309.7C167.6 303.9 175.7 297.3 178.3 295.2C186.7 288.5 191.3 287.2 201.0 289.2C215.5 292.2 224.4 305.1 219.2 315.8C217.6 319.2 216.3 320.5 208.2 326.8C204.2 329.9 196.7 335.8 191.7 339.8C186.6 343.9 180.8 348.5 178.8 350.0C176.8 351.6 172.4 355.3 169.0 358.2C161.5 364.6 158.1 367.3 152.7 371.2C150.4 372.8 144.7 377.2 140.0 381.0C126.0 392.2 92.3 418.8 85.3 424.2C66.2 438.8 65.8 439.3 70.7 443.4C76.2 448.0 138.9 497.3 146.7 503.0C151.7 506.7 162.9 515.5 171.6 522.5C180.3 529.5 190.8 537.8 195.0 541.0C199.1 544.2 204.8 548.7 207.7 551.0C210.5 553.3 223.6 563.9 236.8 574.5C250.0 585.1 263.2 595.7 266.1 598.1C274.3 604.7 303.6 626.1 308.2 628.9C314.5 632.6 349.3 649.9 355.3 652.2C371.6 658.6 381.0 661.2 411.7 667.5C445.8 674.5 442.8 674.0 446.4 674.3C451.5 674.8 452.0 675.8 449.5 680.9C445.1 690.0 444.6 698.0 448.0 706.9C450.5 713.6 449.3 714.5 440.0 713.3Z" />
      </g>
    </svg>
</div>

<script>
(function () {
  var MIN_MS = 1600; 
  var MAX_MS = 8000; 
  var el = document.getElementById('sp');
  if (!el) return;

  var root = document.documentElement;
  var done = false;
  var t0 = Date.now();

  root.classList.add('sp-lock');

  function removeEl() {
    if (el && el.parentNode) el.parentNode.removeChild(el);
  }

  function finish() {
    if (done) return;
    done = true;
    el.classList.add('sp-out');
    root.classList.remove('sp-lock');
    setTimeout(removeEl, 1000);
  }

  function ready() {
    var wait = Math.max(0, MIN_MS - (Date.now() - t0));
    setTimeout(finish, wait);
  }

  if (document.readyState === 'complete') ready();
  else window.addEventListener('load', ready);

  setTimeout(finish, MAX_MS);

  window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
      done = true;
      root.classList.remove('sp-lock');
      removeEl();
    }
  });
})();
</script>

@php
    $phone = '+91 90689 91180';
    $tel = 'tel:+919068991180';
    $img = '/assets/front/imgs/';
    $logo = null; // TODO: logo ka path daalein, jaise '/assets/front/imgs/logo.webp'. Khali chhodne par purane header se auto-pick hoga

    // Photo cards: agar /public/assets/front/imgs/landing/<naam>.webp file maujood ho to wo dikhegi, warna icon tile
    $pic = fn ($n) => file_exists(public_path("assets/front/imgs/landing/$n.webp")) ? "/assets/front/imgs/landing/$n.webp" : null;

    $feats = [['fa-shield-heart', 'Cashless insurance accepted'], ['fa-user-doctor', '5 Eye Specialists'], ['fa-calendar-check', 'Same-week consultation slots']];

    $centers = [
        ['Haldwani', 'Main hospital', 'Khoili Tower, Thandi Sadak, Civil Lines, Haldwani, Uttarakhand 263139', '+91 90689 91180', 'tel:+919068991180', 'Mon–Sat 9 AM–6 PM, Sun 9 AM–2 PM', 'Shubhanu Eye Hospital Civil Lines Haldwani', 29.2183, 79.5130, 'Shubhanu Eye Hospital, Haldwani'],
        ['Almora', 'Eye care center', 'Link Road, Taxi Stand, in front of Shani Dev Mandir, Khalta, Almora', '+91 99977 82961', 'tel:+919997782961', 'Mon–Sat 10 AM–4 PM, Sun 10 AM–2 PM', 'Shani Dev Mandir Khalta Almora Uttarakhand', 29.5971, 79.6591, 'Shubhanu Eye Care Center, Almora'],
        ['Bageshwar', 'Eye care center', 'Bageshwar, Uttarakhand (add full address)', '+91 90689 91180', 'tel:+919068991180', 'Mon–Sat 10 AM–4 PM, Sun closed', 'Bageshwar Uttarakhand', 29.8379, 79.7708, 'Shubhanu Eye Care Center, Bageshwar'],
    ];

    $treatments = [
        [
            'id' => 'cataract', 'a' => 'Cataract', 'b' => 'Surgery', 'badge' => 'Cataract Surgery at Shubhanu Eye Hospital',
            'lead' => 'Achieve clear vision with advanced cataract treatment and expert care at Shubhanu Eye Hospital.',
            'photo' => $img.'11.jpg', 'helpTitle' => 'Cataract Helpline', 'helpText' => 'Call the Cataract Helpline for a customized cataract solution',
            'tabs' => [
                ['Symptoms of Cataract', 'fa-eye', 'Do you experience any of these?', 'These could be signs of Cataract', [
                    ['fa-cloud', 'Blurred, cloudy or dim vision'], ['fa-sun', 'Increased glare or difficulty with bright lights'], ['fa-palette', 'Colors appearing faded or dull'], ['fa-clone', 'Double vision in one eye'],
                ]],
                ['Types of Cataract', 'fa-layer-group', 'Explore the different types of cataracts', 'The type decides when and how we treat it', [
                    ['fa-circle-dot', 'Nuclear cataract: natural lens centre hardens, causing gradual yellowing and blurring'],
                    ['fa-asterisk', 'Cortical cataract: spoke-like opacities form around the lens edges'],
                    ['fa-layer-group', 'Posterior subcapsular cataract: clouding at the back of the lens, reducing near and bright-light vision'],
                    ['fa-baby', 'Congenital cataract: present at birth, affecting early vision development'],
                    ['fa-burst', 'Traumatic cataract: lens becomes cloudy after injury or blunt trauma'],
                    ['fa-rotate', 'Secondary cataract: lens opacity develops after surgery'],
                ]],
                ['Types of Lenses', 'fa-circle-half-stroke', 'Choose the right lens for your vision', 'Your surgeon will advise after your eye scans', [
                    ['fa-circle-dot', 'Monofocal lens: clear distance vision, glasses needed for near vision'],
                    ['fa-circle-half-stroke', 'Toric lens: corrects astigmatism, clear distance vision'],
                    ['fa-circle-nodes', 'Multifocal lens: distance and near vision, reduced dependency on glasses'],
                    ['fa-arrows-left-right', 'EDOF lens: extended distance and intermediate vision with less glare'],
                    ['fa-layer-group', 'Trifocal lens: near, intermediate and distance vision'],
                ]],
            ],
        ],
        [
            'id' => 'lasik', 'a' => 'LASIK', 'b' => 'Surgery', 'badge' => 'LASIK Surgery at Shubhanu Eye Hospital',
            'lead' => 'Reduce your dependence on glasses with advanced LASIK treatment and expert care at Shubhanu Eye Hospital.',
            'photo' => $img.'12.jpg', 'helpTitle' => 'LASIK Helpline', 'helpText' => 'Call the LASIK Helpline for a customized LASIK solution',
            'tabs' => [
                ['Symptoms of LASIK', 'fa-eye', 'Explore your treatment options', 'These could be signs you need vision correction', [
                    ['fa-eye-slash', 'Blurred or distorted vision'], ['fa-binoculars', 'Difficulty seeing distant or near objects'], ['fa-face-frown', 'Eye strain or headache'], ['fa-car', 'Trouble with night driving'], ['fa-glasses', 'Dependence on glasses or contact lenses for daily tasks'],
                ]],
                ['Types of Refractive Errors', 'fa-bullseye', 'Explore the different refractive errors', 'LASIK can correct most of these', [
                    ['fa-minus', 'Myopia (nearsightedness): blurred distance vision'], ['fa-plus', 'Hyperopia (farsightedness): difficulty seeing nearby objects'], ['fa-wave-square', 'Astigmatism: irregular corneal shape distorts vision'], ['fa-book-open', 'Presbyopia: age-related near-vision loss'],
                ]],
                ['Types of LASIK', 'fa-bolt', 'Explore advanced LASIK procedures', 'Your specialist matches the procedure to your cornea', [
                    ['fa-bolt', 'Standard LASIK: laser reshaping after a thin corneal flap'], ['fa-wand-magic-sparkles', 'Femto LASIK (bladeless): entirely laser-created flap'], ['fa-map', 'Contoura Vision LASIK: topography-guided for better visual quality'], ['fa-feather', 'SILK: flapless, minimally invasive laser vision correction'], ['fa-shield', 'PRK / surface ablation: no flap, ideal for thin corneas'],
                ]],
            ],
        ],
    ];

    $pills = [['fa-droplet', 'Glaucoma'], ['fa-heart-pulse', 'Diabetic Retinopathy'], ['fa-circle-dot', 'Cornea'], ['fa-bullseye', 'Refractive Surgeries'], ['fa-child', 'Pediatric Ophthalmology'], ['fa-crosshairs', 'Retina Diseases']];

    $why = [
        ['fa-microscope', 'Advanced Surgical Technology', 'Equipped with state-of-the-art diagnostic and surgical tools, we ensure accurate results and advanced treatment for every patient.', $img.'1/4.png'],
        ['fa-heart-pulse', 'Accurate Diagnosis', 'From routine eye exams to advanced screenings, our specialists use precise diagnostic tools to ensure accurate insights for your eye health.', $img.'1/5.png'],
        ['fa-user-doctor', 'End-to-End Eye Care', 'From first consultation to post-treatment care, our specialists are with you at every step of your eye care journey.', $img.'1/6.png'],
    ];

    $trust = [
        ['Strict Safety-First Protocols', 'Strict hygiene and rigorous quality checks for every procedure.', $img.'gallery/12.jpg'],
        ['Experienced Surgical & Recovery Teams', 'Skilled surgeons and care teams supporting you from consultation to recovery.', $img.'11.jpg'],
        ['Advanced Vision Technology', 'Advanced imaging and precision technology for accurate treatment planning.', $img.'1/4.png'],
    ];
    $tstats = [['fa-eye', '50,000+ Surgeries', 'Successfully performed'], ['fa-award', '20+ Years of Experience', 'Delivering trusted eye care'], ['fa-user-doctor', '5 Eye Specialists', 'Highly qualified and experienced experts'], ['fa-people-group', '1,00,000+ Patients', 'Treated across Kumaon']];

    $reviews = [
        ['Rakesh Joshi', 'Haldwani, Uttarakhand', 'The doctors explained my cataract surgery step by step. The procedure was painless and I could see clearly the next morning. Truly grateful for the care.'],
        ['Neha Sharma', 'Almora, Uttarakhand', 'Clean hospital, short waiting time and a very supportive staff. My mother’s follow-up visits were handled with great care.'],
        ['Amit Verma', 'Bageshwar, Uttarakhand', 'The insurance desk managed the cashless paperwork, so we only had to focus on recovery. Highly recommended.'],
        ['Kavita Bisht', 'Haldwani, Uttarakhand', 'My son’s squint was examined gently and patiently. We finally have a clear treatment plan and he is happy to visit.'],
        ['Mohan Singh', 'Nainital, Uttarakhand', 'I travelled from the hills and was seen on time. The specialist took the time to answer every question I had.'],
        ['Sunita Devi', 'Almora, Uttarakhand', 'Very caring staff. My glaucoma check-ups are now done at the Almora center, so I no longer travel far.'],
    ];

    $story = [
        ['Dr. Bhanu Pratap Singh Pangtey', '(15+ years of surgical experience)', 'MBBS, MS (OPHTHALMOLOGY), FICO. VITREO-RETINA FELLOWSHIP. RETINA SURGERY, VITRECTOMY, RETINAL LASER & INTRAVITREAL INJECTIONS.', $img.'doctors/dr-bhanu-pratap-singh-pangtey.webp',
            'Dr. Bhanu Pratap Singh Pangtey is the Chairman of Shubhanu Eye Hospital and an experienced ophthalmic surgeon specializing in the diagnosis and surgical management of complex retinal and vitreous disorders.',
            'He leads the hospital’s retina services and is available full-time every day. He believes specialist care should not mean traveling far from home, which is why Shubhanu now consults in Almora and Bageshwar too.'],
        ['Dr. Shubha Raguram Pangtey', '(15+ years of surgical experience)', 'MBBS, MS (OPHTHALMOLOGY), FELLOWSHIP IN ORBIT & OCULOPLASTY. OCULAR ONCOLOGY, NEURO-OPHTHALMOLOGY & PEDIATRIC EYE CARE.', $img.'doctors/dr-shubha-raguram-pangtey.webp',
            'Dr. Shubha Raguram Pangtey is the Chairman of Shubhanu Eye Hospital, specializing in orbit, oculoplasty and ocular oncology, with additional expertise in neuro-ophthalmology and pediatric eye care.',
            'She manages complex eyelid, lacrimal, orbital and ocular tumour conditions. Her focus is simple: explain clearly, treat carefully and follow up until recovery is complete.'],
    ];

    $facilities = [['IP / OP Facilities', $img.'11.jpg'], ['Patient-Centered Care', $img.'12.jpg'], ['Technology-Enabled Diagnosis & Treatment', $img.'1/4.png'], ['Renowned Centres of Excellence', $img.'gallery/12.jpg']];

    $faqs = [
        ['How soon can I get an appointment?', 'You can usually get an eye specialist appointment within a few days, based on our doctors’ availability. Call us to schedule the earliest available slot, or book your appointment online at your convenience.'],
        ['Do you accept health insurance?', 'Yes. We are empaneled with national organizations and leading insurers. Our team can help verify your coverage and guide you through the cashless or reimbursement process.'],
        ['Can I walk in without booking?', 'Yes, walk-in patients are welcome. However, booking an appointment is recommended to minimize waiting time and ensure your preferred doctor’s availability.'],
        ['What happens at the first visit?', 'Your first visit includes registration, a preliminary eye examination, a discussion of your symptoms, pupil-dilating drops if required, and a detailed consultation with our specialist. Please allow around 90 minutes.'],
        ['When should I consider cataract surgery?', 'Cataracts commonly develop with age and may cause blurred vision, night glare, difficulty reading or frequent changes in your glasses number. Our specialists will evaluate your eyes and advise if surgery is right for you.'],
        ['Am I eligible for LASIK surgery?', 'Eligibility depends on your age, eye power, corneal thickness and overall eye health. A comprehensive evaluation by our specialists will determine whether LASIK or another procedure is right for you.'],
        ['Is eye surgery painful?', 'Most eye surgeries are virtually painless, as numbing drops or anesthesia are used. You may feel mild discomfort for a short while afterwards. Our team provides medicines and recovery guidance for smooth healing.'],
    ];

    $steps = [['fa-calendar-check', 'Book Your Appointment'], ['fa-clipboard-list', 'Center Registration & Pre-diagnosis'], ['fa-user-doctor', 'Meet your Specialist'], ['fa-eye', 'Begin Your Eye Care Journey']];
    $specialties = ['General eye check-up', 'Cataract', 'LASIK & refractive', 'Retina & vitreous', 'Glaucoma', 'Cornea', 'Pediatric & squint', 'Oculoplasty'];
@endphp

<div class="lp">

    <div class="lp-head" id="lpHead">
        <div class="lp-topbar" id="lp-topbar">
            <div class="lp-wrap lp-topbar__in">
                <a href="{{ $tel }}"><i class="fa-solid fa-phone"></i> {{ $phone }}</a><span class="lp-sep"></span>
                <span><i class="fa-solid fa-clock"></i> Mon–Sat 9 AM to 6 PM</span><span class="lp-sep lp-hide-sm"></span>
                <span class="lp-hide-sm"><i class="fa-solid fa-location-dot"></i> Haldwani, Uttarakhand</span>
            </div>
        </div>
        <div class="lp-nav">
            <div class="lp-wrap lp-nav__in">
                <a href="{{ url('/') }}" class="lp-logo" aria-label="Shubhanu Eye Hospital">
                    <img class="lp-logo__img" alt="Shubhanu Eye Hospital" @if($logo) src="{{ $logo }}" @else hidden @endif>
                    <span class="lp-logo__txt" @if($logo) hidden @endif>Shubhanu <small>Eye Hospital</small></span>
                </a>
                <div class="lp-menu" id="lpMenu">
                    <a href="#lpCenters">Find a Center</a><a href="#lpServices">Services</a><a href="#lpWhy">Why Us?</a><a href="#lpFaq">FAQs</a>
                </div>
                <a href="#lpBook" class="lp-pillbtn lp-pillbtn--sm lp-nav__book">Book Appointment</a>
                <button type="button" class="lp-burger" id="lpBurger" aria-label="Menu" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
            </div>
        </div>
    </div>

    <section class="lp-hero">
        <div class="lp-wrap">
            <div class="lp-hero__copy">
                <h1 class="lp-hero__title"><span class="lp-line">Kumaon’s Trusted</span><span class="lp-line lp-acc">Eye Care Network.</span></h1>
                <p class="lp-hero__lead">Cataract, LASIK, Retina &amp; Comprehensive Eye Care Across Haldwani, Almora &amp; Bageshwar</p>
                <div class="lp-rated"><span>Trusted by</span><b><span class="lp-stars">@for($i=0;$i<5;$i++)<i class="fa-solid fa-star"></i>@endfor</span> 1,00,000+ patients</b></div>
                <div class="lp-feats">
                    @foreach ($feats as $f)<div class="lp-feat"><span><i class="fa-solid {{ $f[0] }}"></i></span><p>{{ $f[1] }}</p></div>@endforeach
                </div>
                <div class="lp-avail"><span class="lp-avail__ico"><i class="fa-solid fa-location-dot"></i></span><div><small>Available across</small><strong>3 Centers <em>|</em> Kumaon, Uttarakhand</strong></div></div>
                <a href="#lpBook" class="lp-pillbtn lp-pillbtn--white">Schedule A Consultation</a>
            </div>
        </div>
    </section>
   
    <section class="lp-sec lp-booking" id="lpBook">
        <div class="lp-wrap lp-booking__grid">
            <div>
                <h2 class="lp-h lp-h--xl">Book an appointment at a <em>Shubhanu eye hospital near you</em></h2>
                <div class="lp-call">
                    <div class="lp-call__l">
                        <h3>Speak to an eye care expert</h3>
                        <p>Get instant assistance for appointments, treatment &amp; more</p>
                        <a href="{{ $tel }}" class="lp-call__num"><i class="fa-solid fa-phone"></i> {{ $phone }}</a>
                        <div class="lp-call__time"><span class="lp-call__clock"><i class="fa-solid fa-clock"></i></span><div>Available Every Day<br><b>9:00 am to 6:00 pm</b></div></div>
                    </div>
                    <div class="lp-call__r"><a href="{{ $tel }}" class="lp-pillbtn lp-pillbtn--sm">Call Now</a></div>
                </div>
            </div>
            <div>
                <div class="lp-book" data-book>
                    <form class="lp-bk" method="POST" action="{{ route('eyecare.book') }}" novalidate>
                        @csrf
                        <header class="lp-bk__head"><h3>Self Booking</h3><p>Book your appointment in just a few simple steps.</p></header>
                        <ol class="lp-bk__steps"><li class="is-on" data-dot="1">Step 1</li><li data-dot="2">Step 2</li></ol>
                        <div class="lp-bk__body">
                            <div class="lp-bk__pane is-on" data-pane="1">
                                <div class="lp-row">
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-map"></i></span><select name="state" required><option>Uttarakhand</option></select></label>
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-city"></i></span><select name="city" data-city required><option value="">Select City*</option>@foreach ($centers as $c)<option>{{ $c[0] }}</option>@endforeach</select></label>
                                </div>
                                <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-hospital"></i></span><select name="hospital" data-hospital required><option value="">Select Hospital*</option>@foreach ($centers as $c)<option value="{{ $c[0] }}">{{ $c[9] }}</option>@endforeach</select></label>
                                <div class="lp-row">
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-calendar-days"></i></span><input type="date" name="date" min="{{ date('Y-m-d') }}" required></label>
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-clock"></i></span><select name="slot" required><option value="">Select Time Slot*</option><option>Morning (9 AM–12 PM)</option><option>Afternoon (12 PM–3 PM)</option><option>Evening (3 PM–6 PM)</option></select></label>
                                </div>
                                <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-stethoscope"></i></span><select name="specialty" required><option value="">Select Specialty*</option>@foreach ($specialties as $s)<option>{{ $s }}</option>@endforeach</select></label>
                                <label class="lp-consent"><input type="checkbox" required checked> <span>I authorize Shubhanu Eye Hospital and its representatives to Call, SMS, Email, or WhatsApp me. Your data is securely stored and will never be shared or misused without your consent.</span></label>
                                <button type="button" class="lp-pillbtn lp-pillbtn--block" data-next disabled>Next</button>
                            </div>
                            <div class="lp-bk__pane" data-pane="2">
                                <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-user"></i></span><input type="text" name="name" placeholder="Full Name*" required></label>
                                <label class="lp-f lp-f--phone"><span class="lp-f__i"><i class="fa-solid fa-phone"></i></span><b>+91 |</b><input type="tel" name="phone" placeholder="Mobile Number*" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" required></label>
                                <div class="lp-row">
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-cake-candles"></i></span><input type="number" name="age" min="1" max="110" placeholder="Age*" required></label>
                                    <label class="lp-f"><span class="lp-f__i"><i class="fa-solid fa-venus-mars"></i></span><select name="gender" required><option value="">Select Gender*</option><option>Male</option><option>Female</option><option>Other</option></select></label>
                                </div>
                                <label class="lp-consent"><input type="checkbox" required checked> <span>I authorize Shubhanu Eye Hospital and its representatives to Call, SMS, Email, or WhatsApp me. Your data is securely stored and will never be shared or misused without your consent.</span></label>
                                <div class="lp-bk__btns"><button type="button" class="lp-pillbtn lp-pillbtn--ghost back-btn" data-back>Back</button><button type="submit" class="lp-pillbtn">Submit</button></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-sec lp-net">
        <div class="lp-wrap">
            <h2 class="lp-h lp-h--xl lp-center lp-reveal"><em>Eye Care Network</em> Across Kumaon</h2>
            <div class="lp-net__grid">
                <div class="lp-net__col">
                    <div class="lp-nstat lp-reveal"><span class="lp-nstat__i"><i class="fa-solid fa-hospital"></i></span><div><strong><span class="lp-count" data-to="3">0</span></strong><b>Centers</b><small>Haldwani, Almora &amp; Bageshwar</small></div></div>
                    <div class="lp-nstat lp-reveal"><span class="lp-nstat__i"><i class="fa-solid fa-user-doctor"></i></span><div><strong><span class="lp-count" data-to="5">0</span></strong><b>Eye Specialists</b><small>Experienced &amp; Dedicated</small></div></div>
                </div>
                <div class="lp-map lp-reveal">
                    <svg viewBox="-10 -10 440 400" role="img" aria-label="Map of Uttarakhand with Shubhanu centers in Haldwani, Almora and Bageshwar">
                        <defs>
                            <clipPath id="lpUk"><path d="M3.5 149.3 L29.6 74.6 L76.9 54.3 L142 29.9 L183.4 13.6 L236.7 47.5 L289.9 88.2 L342.8 122.1 L411.8 172.3 L360.9 210.3 L319.5 244.2 L304.1 305.3 L301.8 342 L266.3 366.4 L207 369.1 L148 312 L106.5 264.5 L71 217 L29.6 196.6 Z"/></clipPath>
                            <pattern id="lpDots" width="14" height="14" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.2" fill="rgba(36,116,140,.2)"/></pattern>
                        </defs>
                        <path class="lp-map__shadow" transform="translate(7 9)" d="M3.5 149.3 L29.6 74.6 L76.9 54.3 L142 29.9 L183.4 13.6 L236.7 47.5 L289.9 88.2 L342.8 122.1 L411.8 172.3 L360.9 210.3 L319.5 244.2 L304.1 305.3 L301.8 342 L266.3 366.4 L207 369.1 L148 312 L106.5 264.5 L71 217 L29.6 196.6 Z"/>
                        <path class="lp-map__state" d="M3.5 149.3 L29.6 74.6 L76.9 54.3 L142 29.9 L183.4 13.6 L236.7 47.5 L289.9 88.2 L342.8 122.1 L411.8 172.3 L360.9 210.3 L319.5 244.2 L304.1 305.3 L301.8 342 L266.3 366.4 L207 369.1 L148 312 L106.5 264.5 L71 217 L29.6 196.6 Z"/>
                        <g clip-path="url(#lpUk)"><rect width="430" height="380" fill="url(#lpDots)"/><path class="lp-map__kumaon" d="M236 0 L236.7 47.5 L224.9 149.3 L195.4 224 L154 305 L150 380 L430 380 L430 0 Z"/></g>
                        <path class="lp-peak" d="M150 78 l10 -18 l10 18 z"/><path class="lp-peak" d="M196 66 l8 -14 l8 14 z"/><path class="lp-peak" d="M262 104 l10 -18 l10 18 z"/><path class="lp-peak" d="M312 142 l9 -16 l9 16 z"/>
                        <path class="lp-map__edge" d="M3.5 149.3 L29.6 74.6 L76.9 54.3 L142 29.9 L183.4 13.6 L236.7 47.5 L289.9 88.2 L342.8 122.1 L411.8 172.3 L360.9 210.3 L319.5 244.2 L304.1 305.3 L301.8 342 L266.3 366.4 L207 369.1 L148 312 L106.5 264.5 L71 217 L29.6 196.6 Z"/>
                        <text class="lp-map__region" x="318" y="205" text-anchor="middle">KUMAON</text><text class="lp-map__region lp-map__region--g" x="72" y="150" text-anchor="middle">GARHWAL</text>
                        <path class="lp-map__route" d="M232 309 Q 254 284 250 258 T 263 225"/>
                        <g class="lp-pin" transform="translate(263 225)"><circle class="pulse" r="10"/><circle class="dot" r="7"/><line x1="-8" x2="-24" y1="0" y2="0"/><g transform="translate(-24 0)"><rect x="-92" y="-14" width="92" height="28" rx="14"/><text x="-46" y="5" text-anchor="middle">Bageshwar</text></g></g>
                        <g class="lp-pin" transform="translate(250 258)"><circle class="pulse" r="10"/><circle class="dot" r="7"/><line x1="-8" x2="-24" y1="0" y2="0"/><g transform="translate(-24 0)"><rect x="-68" y="-14" width="68" height="28" rx="14"/><text x="-34" y="5" text-anchor="middle">Almora</text></g></g>
                        <g class="lp-pin lp-pin--main" transform="translate(232 309)"><circle class="pulse" r="13"/><circle class="dot" r="9"/><line x1="-10" x2="-24" y1="0" y2="0"/><g transform="translate(-24 0)"><rect x="-84" y="-14" width="84" height="28" rx="14"/><text x="-42" y="5" text-anchor="middle">Haldwani</text></g></g>
                    </svg>
                    <div class="lp-map__legend"><span><b class="lp-key lp-key--gold"></b> Main hospital</span><span><b class="lp-key"></b> Eye care center</span><span><b class="lp-key lp-key--zone"></b> Kumaon region</span></div>
                </div>
                <div class="lp-net__col">
                    <div class="lp-nstat lp-reveal"><span class="lp-nstat__i"><i class="fa-solid fa-award"></i></span><div><strong><span class="lp-count" data-to="20">0</span>+</strong><b>Years</b><small>of Eye Care Experience</small></div></div>
                    <div class="lp-nstat lp-reveal"><span class="lp-nstat__i"><i class="fa-solid fa-eye"></i></span><div><strong><span class="lp-count" data-to="100000" data-indian="1">0</span>+</strong><b>Patients Treated</b><small>Thousands of clearer days &amp; lives improved</small></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-sec lp-centers" id="lpCenters">
        <div class="lp-wrap">
            <h2 class="lp-h lp-h--xl lp-center lp-reveal">Find a <em>Center</em> Near You</h2>
            <div class="lp-filter lp-reveal">
                <label class="lp-sel"><select id="lpState"><option>Uttarakhand</option></select></label>
                <label class="lp-sel"><select id="lpCity"><option value="all">All Cities</option>@foreach ($centers as $c)<option>{{ $c[0] }}</option>@endforeach</select></label>
                <button type="button" class="lp-loc" id="lpLoc">Use My Location</button>
                <button type="button" class="lp-locico" id="lpLocIco" aria-label="Use my location"><i class="fa-solid fa-crosshairs"></i></button>
            </div>
            <p class="lp-none" id="lpNone" hidden>No center found</p>
            <div class="lp-rail lp-rail--c" id="lpCenterRail">
                @foreach ($centers as $c)
                    <article class="lp-cc" data-city="{{ $c[0] }}" data-lat="{{ $c[7] }}" data-lng="{{ $c[8] }}">
                        <div class="lp-cc__top"><span class="lp-cc__pin"><i class="fa-solid fa-location-dot"></i></span><span class="lp-tag">{{ $c[1] }}</span></div>
                        <h3>{{ $c[9] }}</h3>
                        <ul>
                            <li><i class="fa-solid fa-location-dot"></i> {{ $c[2] }}</li>
                            <li><i class="fa-solid fa-clock"></i> {{ $c[5] }}</li>
                            <li><i class="fa-solid fa-phone"></i> <a href="{{ $c[4] }}">{{ $c[3] }}</a></li>
                        </ul>
                        <div class="lp-cc__btns"><a href="{{ $c[4] }}" class="lp-pillbtn lp-pillbtn--sm">Call</a><a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($c[6]) }}" class="lp-pillbtn lp-pillbtn--sm lp-pillbtn--ghost btn-directions">Directions</a></div>
                    </article>
                @endforeach
            </div>
            <div class="lp-arrows lp-arrows--c" data-for="lpCenterRail"><button type="button" data-dir="-1" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button><button type="button" data-dir="1" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button></div>
        </div>
    </section>

    <div id="lpServices">
    @foreach ($treatments as $t)
        <section class="lp-sec lp-treat">
            <div class="lp-wrap lp-treat__grid">
                <div class="lp-treat__l lp-reveal">
                    <h2 class="lp-h">{{ $t['a'] }} <em>{{ $t['b'] }}</em></h2>
                    <div class="lp-badge"><span><i class="fa-solid fa-shield-heart"></i></span><b>{{ $t['badge'] }}</b></div>
                    <p class="lp-small">{{ $t['lead'] }}</p>
                    <div class="lp-treat__photo"><img src="{{ $t['photo'] }}" alt="{{ $t['a'] }} {{ $t['b'] }}" loading="lazy"></div>
                    <div class="lp-help">
                        <h3>{{ $t['helpTitle'] }}</h3><p>{{ $t['helpText'] }}</p>
                        <div class="lp-help__row"><span><i class="fa-solid fa-award"></i> Expert Guidance</span><a href="{{ $tel }}"><i class="fa-solid fa-phone-volume"></i> {{ $phone }}</a></div>
                        <a href="{{ $tel }}" class="lp-pillbtn lp-pillbtn--sm">{{ $t['helpTitle'] }}</a>
                        <small>Get expert advice and answers to all your questions</small>
                    </div>
                </div>
                <div class="lp-treat__r lp-reveal" data-tabs>
                    <div class="lp-tabs">
                        @foreach ($t['tabs'] as $k => $tab)<button type="button" class="{{ $k == 0 ? 'is-on' : '' }}" data-tab="{{ $k }}"><i class="fa-solid {{ $tab[1] }}"></i> {{ $tab[0] }}</button>@endforeach
                    </div>
                    <div class="lp-panel">
                        @foreach ($t['tabs'] as $k => $tab)
                            <div class="lp-tabpane {{ $k == 0 ? 'is-on' : '' }}" data-pane="{{ $k }}">
                                <p class="lp-tabpane__head"><i class="fa-solid fa-arrow-turn-down"></i> <b>{{ $tab[2] }}</b><small>{{ $tab[3] }}</small></p>
                                <div class="lp-cards">
                                    @foreach ($tab[4] as $j => $card)
                                        @php $p = $pic($t['id'].'-'.$k.'-'.($j + 1)); @endphp
                                        <div class="lp-tcard">
                                            <div class="lp-tcard__img">@if($p)<img src="{{ $p }}" alt="{{ $card[1] }}" loading="lazy">@else<i class="fa-solid {{ $card[0] }}"></i>@endif</div>
                                            <p>{{ $card[1] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endforeach
    </div>

    <section class="lp-spec">
        <div class="lp-wrap">
            <div class="lp-spec__box">
                <span class="lp-spec__tab">Other Specialities</span>
                <div class="lp-spec__row">@foreach ($pills as $p)<a href="#lpBook" class="lp-spill"><span><i class="fa-solid {{ $p[0] }}"></i></span>{{ $p[1] }}</a>@endforeach</div>
            </div>
        </div>
    </section>

    <section class="lp-why" id="lpWhy">
        <div class="lp-wrap">
            <div class="lp-why__box">
                <div class="lp-why__rings" aria-hidden="true"><i></i><i></i><i></i></div>
                <h2 class="lp-h lp-h--light">Why Choose <em>Shubhanu?</em></h2>
                <div class="lp-why__grid">
                    <div class="lp-why__img lp-reveal"><img src="{{ $why[0][3] }}" alt="" loading="lazy"></div>
                    <div class="lp-why__txt lp-reveal"><div><span><i class="fa-solid {{ $why[0][0] }}"></i></span><h3>{{ $why[0][1] }}</h3></div><p>{{ $why[0][2] }}</p></div>
                    <div class="lp-why__img lp-reveal"><img src="{{ $why[1][3] }}" alt="" loading="lazy"></div>
                    <div class="lp-why__txt lp-reveal"><div><span><i class="fa-solid {{ $why[1][0] }}"></i></span><h3>{{ $why[1][1] }}</h3></div><p>{{ $why[1][2] }}</p></div>
                    <div class="lp-why__img lp-reveal"><img src="{{ $why[2][3] }}" alt="" loading="lazy"></div>
                    <div class="lp-why__txt lp-reveal"><div><span><i class="fa-solid {{ $why[2][0] }}"></i></span><h3>{{ $why[2][1] }}</h3></div><p>{{ $why[2][2] }}</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-sec lp-trust">
        <div class="lp-wrap">
            <div class="lp-trust__head lp-reveal">
                <div class="lp-trust__title"><h2 class="lp-h">Surgery <em>You Can Trust</em></h2><p class="lp-small">Precision technology paired with expert surgical care for safe, reliable vision correction.</p></div>
                <a href="#lpBook" class="lp-pillbtn lp-pillbtn--sm">Book Appointment</a>
            </div>
            <div class="lp-trust__grid">
                @foreach ($trust as $i => $t)
                    <article class="lp-tr lp-reveal" style="--d: {{ $i * .1 }}s"><img src="{{ $t[2] }}" alt="" loading="lazy"><h3>{{ $t[0] }}</h3><p>{{ $t[1] }}</p></article>
                @endforeach
                <div class="lp-tstats lp-reveal">
                    @foreach ($tstats as $s)<div><span><i class="fa-solid {{ $s[0] }}"></i></span><b>{{ $s[1] }}</b><small>{{ $s[2] }}</small></div>@endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="lp-sec lp-reviews">
        <div class="lp-wrap">
            <h2 class="lp-h lp-reveal">Customer Experiences <em>That Drive Trust</em></h2>
            <div class="lp-rail lp-rail--r" id="lpRevRail">
                @foreach ($reviews as $r)
                    <figure class="lp-rev"><span class="lp-stars">@for($i=0;$i<5;$i++)<i class="fa-solid fa-star"></i>@endfor</span><blockquote>{{ $r[2] }}</blockquote><figcaption><b>{{ $r[0] }}</b><small>{{ $r[1] }}</small></figcaption><i class="fa-solid fa-quote-right lp-rev__q"></i></figure>
                @endforeach
            </div>
            <div class="lp-pager">
                <button type="button" data-rail="lpRevRail" data-dir="-1" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
                <span class="lp-dots" data-dots="lpRevRail"></span>
                <button type="button" data-rail="lpRevRail" data-dir="1" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </section>

    <section class="lp-sec lp-story">
        <div class="lp-wrap">
            @foreach ($story as $i => $s)
                <div class="lp-sdoc {{ $i == 0 ? 'is-on' : '' }}" data-doc="{{ $i }}">
                    <div class="lp-sdoc__l">
                        <h2 class="lp-h lp-h--lg">The Story Behind <em>Our Journey</em></h2>
                        <h3>{{ $s[0] }}</h3><p class="lp-small">{{ $s[1] }}</p>
                        <div class="lp-sdoc__q">{{ $s[2] }}</div>
                        <div class="lp-seg" data-story><button type="button" class="{{ $i == 0 ? 'is-on' : '' }}" data-i="0">Dr. Bhanu</button><button type="button" class="{{ $i == 1 ? 'is-on' : '' }} btn-dr-shubha" data-i="1">Dr. Shubha</button></div>
                    </div>
                    <div class="lp-sdoc__photo"><img src="{{ $s[3] }}" alt="{{ $s[0] }}" loading="lazy"></div>
                    <div class="lp-sdoc__text"><p>{{ $s[4] }}</p><p>{{ $s[5] }}</p></div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="lp-sec lp-fac">
        <div class="lp-wrap">
            <div class="lp-trust__head lp-reveal"><h2 class="lp-h">Patient Facilities <em>&amp; Infrastructure</em></h2><a href="#lpBook" class="lp-pillbtn lp-pillbtn--sm">Book Appointment</a></div>
            <div class="lp-fac__grid">
                @foreach ($facilities as $i => $f)<figure class="lp-fcard lp-reveal" style="--d: {{ $i * .08 }}s"><img src="{{ $f[1] }}" alt="{{ $f[0] }}" loading="lazy"><figcaption>{{ $f[0] }}</figcaption></figure>@endforeach
            </div>
        </div>
    </section>

    <section class="lp-sec lp-faq" id="lpFaq">
        <div class="lp-wrap lp-faq__grid">
            <h2 class="lp-h lp-reveal">Frequently <em>Asked Questions</em></h2>
            <div class="lp-faq__list" data-faq>
                @foreach ($faqs as $i => $f)
                    <div class="lp-qa {{ $i == 0 ? 'is-open' : '' }} lp-reveal" style="--d: {{ $i * .04 }}s">
                        <button type="button" class="lp-qa__h" aria-expanded="{{ $i == 0 ? 'true' : 'false' }}"><span>{{ $f[0] }}</span><i class="fa-solid {{ $i == 0 ? 'fa-minus' : 'fa-plus' }}"></i></button>
                        <div class="lp-qa__b"><p>{{ $f[1] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="lp-sec lp-next">
        <div class="lp-wrap">
            <div class="lp-next__box">
                <div class="lp-next__l">
                    <h2 class="lp-h lp-h--light">What Happens <em>Next?</em></h2>
                    <ol class="lp-steps">
                        @foreach ($steps as $i => $s)<li><span class="lp-steps__no"><small>Step</small>0{{ $i + 1 }}</span><span class="lp-steps__dot"></span><span class="lp-steps__ico"><i class="fa-solid {{ $s[0] }}"></i></span><b>{{ $s[1] }}</b></li>@endforeach
                    </ol>
                </div>
                <div class="lp-next__doc"><img src="{{ $img }}doctors/dr-bhanu-pratap-singh-pangtey.webp" alt="Shubhanu Eye Hospital doctor" loading="lazy"></div>
                <div class="lp-next__form" data-book-clone></div>
            </div>
        </div>
    </section>

    <section class="lp-final">
        <div class="lp-wrap lp-final__in">
            <img class="lp-fl f1" src="{{ $img }}doctors/dr-shubha-raguram-pangtey.webp" alt="">
            <img class="lp-fl f2" src="{{ $img }}11.jpg" alt="">
            <img class="lp-fl f3" src="{{ $img }}doctors/dr-nabeel-firoz.webp" alt="">
            <img class="lp-fl f4" src="{{ $img }}12.jpg" alt="">
            <img class="lp-fl f5" src="{{ $img }}doctors/dr-shagun-sood.webp" alt="">
            <img class="lp-fl f6" src="{{ $img }}doctors/dr-mohd-sufyan-danish.webp" alt="">
            <div class="lp-final__mid">
                <h2 class="lp-h">Don’t Wait to <em>Protect Your Vision</em></h2>
                <p class="lp-final__sub">Book your first consultation today</p>
                <div class="lp-call lp-call--mini">
                    <h3>Speak to an eye care expert</h3><p>Get instant assistance for appointments, treatment &amp; more</p>
                    <a href="{{ $tel }}" class="lp-call__num"><i class="fa-solid fa-phone"></i> {{ $phone }}</a>
                    <div class="lp-call__time"><span class="lp-call__clock"><i class="fa-solid fa-clock"></i></span><div>Available Every Day<br><b>9:00 am to 6:00 pm</b></div></div>
                    <a href="{{ $tel }}" class="lp-pillbtn lp-pillbtn--block">Call Now</a>
                </div>
            </div>
        </div>
    </section>

    <a href="{{ $tel }}" class="lp-fab" aria-label="Call Shubhanu Eye Hospital"><i class="fa-solid fa-phone"></i></a>
    <div class="lp-mbar"><a href="{{ $tel }}" class="lp-mbar__call"><i class="fa-solid fa-phone"></i> Call</a><a href="#lpBook" class="lp-mbar__book">Book Appointment</a></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* reveal + counters */
    var showAll = reduce || !('IntersectionObserver' in window);
    if (showAll) { $$('.lp-reveal').forEach(function (el) { el.classList.add('is-in'); }); }
    else { var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } }); }, { threshold: .15 }); $$('.lp-reveal').forEach(function (el) { io.observe(el); }); }
    function count(el) {
        var to = +el.dataset.to, ind = el.dataset.indian === '1', t0 = null;
        if (reduce) { el.textContent = ind ? to.toLocaleString('en-IN') : to; return; }
        (function s(ts) { if (!t0) t0 = ts; var p = Math.min((ts - t0) / 1600, 1), v = Math.floor(to * (1 - Math.pow(1 - p, 3))); el.textContent = ind ? v.toLocaleString('en-IN') : v; if (p < 1) requestAnimationFrame(s); })(performance.now());
    }
    if (!showAll) { var co = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { count(e.target); co.unobserve(e.target); } }); }, { threshold: .6 }); $$('.lp-count').forEach(function (c) { co.observe(c); }); }
    else { $$('.lp-count').forEach(count); }

    /* fixed header: body spacing, mobile menu, logo borrowed from the old header */
    var head = document.getElementById('lpHead');
    function pad() { document.body.style.setProperty('padding-top', head.offsetHeight + 'px', 'important'); }
    pad(); window.addEventListener('resize', pad); window.addEventListener('load', pad);
    var burger = document.getElementById('lpBurger'), menu = document.getElementById('lpMenu');
    burger.addEventListener('click', function () { var o = menu.classList.toggle('is-open'); burger.setAttribute('aria-expanded', o); });
    var logoImg = head.querySelector('.lp-logo__img');
    if (logoImg.hidden) {
        var found = $$('img').filter(function (im) { return !head.contains(im) && /logo|shubhanu/i.test((im.getAttribute('src') || '') + ' ' + (im.alt || '')) && im.closest('header, .header, #header, nav, .navbar, .site-header, .main-header, .top-header'); })[0];
        if (found) { logoImg.src = found.currentSrc || found.src; logoImg.hidden = false; head.querySelector('.lp-logo__txt').hidden = true; }
    }
    $$('.lp a[href^="#lp"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var t = document.querySelector(a.getAttribute('href')); if (!t) return;
            e.preventDefault(); menu.classList.remove('is-open');
            t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: a.getAttribute('href') === '#lpBook' ? 'center' : 'start' });
        });
    });

    /* booking forms (first one + a clone in "What happens next") */
    var first = document.querySelector('[data-book]'), mount = document.querySelector('[data-book-clone]');
    if (first && mount) { var cl = first.cloneNode(true); cl.querySelector('form').reset(); mount.appendChild(cl); }
    $$('[data-book]').forEach(function (box) {
        var panes = $$('[data-pane]', box), dots = $$('[data-dot]', box), next = box.querySelector('[data-next]');
        var req = $$('[data-pane="1"] [required]', box);
        function ok() { return req.every(function (f) { return f.checkValidity(); }); }
        function sync() { next.disabled = !ok(); }
        req.forEach(function (f) { f.addEventListener('input', sync); f.addEventListener('change', sync); }); sync();
        var city = box.querySelector('[data-city]'), hosp = box.querySelector('[data-hospital]');
        city.addEventListener('change', function () { hosp.value = city.value; sync(); });
        function go(n) { panes.forEach(function (p) { p.classList.toggle('is-on', p.dataset.pane == n); }); dots.forEach(function (d) { d.classList.toggle('is-on', +d.dataset.dot <= n); }); }
        next.addEventListener('click', function () { if (ok()) go(2); });
        box.querySelector('[data-back]').addEventListener('click', function () { go(1); });
    });

    /* treatment tabs */
    $$('[data-tabs]').forEach(function (root) {
        $$('.lp-tabs button', root).forEach(function (b) {
            b.addEventListener('click', function () {
                $$('.lp-tabs button', root).forEach(function (x) { x.classList.toggle('is-on', x === b); });
                $$('.lp-tabpane', root).forEach(function (p) { p.classList.toggle('is-on', p.dataset.pane === b.dataset.tab); });
            });
        });
    });

    /* find a center: filter + nearest via geolocation */
    var citySel = document.getElementById('lpCity'), cards = $$('.lp-cc'), none = document.getElementById('lpNone');
    function filter() { var v = citySel.value, n = 0; cards.forEach(function (c) { var s = v === 'all' || c.dataset.city === v; c.hidden = !s; if (s) n++; }); none.hidden = n > 0; }
    citySel.addEventListener('change', filter);
    function locate() {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(function (pos) {
            var best = null, bd = 1e9;
            cards.forEach(function (c) {
                var dx = (pos.coords.latitude - c.dataset.lat) * 111, dy = (pos.coords.longitude - c.dataset.lng) * 96, d = dx * dx + dy * dy;
                if (d < bd) { bd = d; best = c; }
            });
            if (best) { citySel.value = best.dataset.city; filter(); }
        });
    }
    document.getElementById('lpLoc').addEventListener('click', locate); document.getElementById('lpLocIco').addEventListener('click', locate);

    /* rails: arrows + dots */
    function rail(id, a) { var r = document.getElementById(id); r.scrollBy({ left: a * (r.firstElementChild.offsetWidth + 20), behavior: reduce ? 'auto' : 'smooth' }); }
    $$('.lp-arrows').forEach(function (w) { $$('button', w).forEach(function (b) { b.addEventListener('click', function () { rail(w.dataset.for, +b.dataset.dir); }); }); });
    $$('[data-rail]').forEach(function (b) { b.addEventListener('click', function () { rail(b.dataset.rail, +b.dataset.dir); }); });
    $$('[data-dots]').forEach(function (w) {
        var r = document.getElementById(w.dataset.dots);
        function build() { var pages = Math.max(1, Math.ceil(r.scrollWidth / r.clientWidth - .05)); w.innerHTML = ''; for (var i = 0; i < pages; i++) w.appendChild(document.createElement('i')); mark(); }
        function mark() { var pages = w.children.length, i = Math.round(r.scrollLeft / (r.scrollWidth - r.clientWidth || 1) * (pages - 1)); $$('i', w).forEach(function (d, k) { d.classList.toggle('is-on', k === i); }); }
        r.addEventListener('scroll', mark, { passive: true }); window.addEventListener('resize', build); build();
    });

    /* story switch */
    $$('[data-story] button').forEach(function (b) { b.addEventListener('click', function () { $$('[data-doc]').forEach(function (d) { d.classList.toggle('is-on', d.dataset.doc === b.dataset.i); }); }); });

    /* faq accordion */
    $$('[data-faq] .lp-qa__h').forEach(function (h) {
        h.addEventListener('click', function () {
            var item = h.parentNode, open = !item.classList.contains('is-open');
            $$('[data-faq] .lp-qa').forEach(function (q) { q.classList.remove('is-open'); q.querySelector('.lp-qa__h').setAttribute('aria-expanded', 'false'); q.querySelector('i').className = 'fa-solid fa-plus'; });
            if (open) { item.classList.add('is-open'); h.setAttribute('aria-expanded', 'true'); h.querySelector('i').className = 'fa-solid fa-minus'; }
        });
    });
});
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
  const topbar = document.getElementById("lp-topbar");
  if (!topbar) return;

  let lastScrollY = window.scrollY;
  let ticking = false;
  const hideAfter = 100; // kitne px scroll ke baad hide ho

  function handleScroll() {
    const currentScrollY = window.scrollY;

    if (currentScrollY > hideAfter && currentScrollY > lastScrollY) {
      // neeche scroll -> hide
      topbar.classList.add("lp-topbar-hidden");
    } else if (currentScrollY < lastScrollY) {
      // upar scroll -> show
      topbar.classList.remove("lp-topbar-hidden");
    }

    lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
    ticking = false;
  }

  window.addEventListener("scroll", function () {
    if (!ticking) {
      window.requestAnimationFrame(handleScroll);
      ticking = true;
    }
  }, { passive: true });
});
</script>
@include('front.partials.eyecare-booking-js')
@endsection