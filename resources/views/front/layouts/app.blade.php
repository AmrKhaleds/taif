<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>طيف | هدايا مزاجية وبطاقات مشاعر</title>
    <link rel="icon" href="{{ asset('front/images/navLogo.png') }}" type="image/x-icon">

    <link rel="icon" href="https://raw.githubusercontent.com/Mortis-Web/taif-gifts/main/logo.png"
        type="image/x-icon" />

    <!-- Open Graph (Facebook / LinkedIn) -->
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="ar_AR" />
    <meta property="og:title" content="طيف | هدايا وبطاقات تعبر عن مشاعرك" />
    <meta property="og:image" content="{{ asset('front/images/navLogo.png') }}" />
    <meta property="og:description"
        content="طيف يقدم هدايا مبتكرة مثل جار المشاعر الذي يحتوي على بطاقات ورسائل تعبر عن حالتك المزاجية." />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="طيف | بطاقات وهدايا للمشاعر" />
    <meta name="twitter:image" content="{{ asset('front/images/navLogo.png') }}" />
    <meta name="twitter:description"
        content="اكتشف هدايا طيف: بطاقات مشاعر، رسائل تحفيزية، وهدايا تعتمد على حالتك النفسية." />


    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

    <!-- Project Styles -->
    <link rel="stylesheet" href="{{ asset('front/css/reset.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}" />
</head>


<body>
    <nav id="navbar" data-aos="fade-down">
        <div class="container" id="nav_container">
            <a href="{{ route('front.home') }}"><img src="{{ asset('front/images/navLogo.png') }}" alt="logo"
                    class="logo" /></a>
            <ul>
                <span class="main_Links">
                    @php
                        $isHome = Route::currentRouteName() === 'front.home';
                    @endphp
                    <li class="navLink">
                        <a href="{{ $isHome ? '#home' : route('front.home') }}">

                            الرئيسية
                        </a>
                    </li>

                    <li class="navLink">
                        <a href="{{ $isHome ? '#feelings' : route('front.home') }}">


                            مرطبان رسائل المشاعر </a>
                    </li>
                    <li class="navLink">
                        <a href="{{ $isHome ? '#dictionary' : route('front.home') }}">

                            دليل الرسائل
                        </a>
                    </li>

                    <li class="navLink">
                        <a href="{{ $isHome ? '#price' : route('front.home') }}">


                            السعر والعرض
                        </a>
                    </li>
                </span>


            </ul>

            <ul>

                <button type="button" class="contact">
                    <a href="{{ route('front.checkout') }}">

                        اطلبه الأن
                        <svg width="26" height="25" viewBox="0 0 26 25" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19.3139 18.3438C17.6762 18.3422 16.3472 19.6687 16.3456 21.3066C16.344 22.9446 17.6704 24.2736 19.3081 24.2753C20.9459 24.2768 22.2748 22.9503 22.2764 21.3124C22.2764 21.3114 22.2764 21.3105 22.2764 21.3095C22.2749 19.6733 20.9498 18.3469 19.3139 18.3438Z"
                                fill="white" />
                            <path
                                d="M24.5733 4.15059C24.5023 4.13685 24.4302 4.12987 24.358 4.12976H6.30255L6.01659 2.21645C5.83842 0.945789 4.75167 0.000391007 3.46871 0H1.14384C0.512101 0 0 0.512163 0 1.14397C0 1.77578 0.512101 2.28795 1.14384 2.28795H3.47155C3.61699 2.28689 3.74009 2.39519 3.75751 2.53964L5.51901 14.6143C5.76051 16.1486 7.08011 17.2805 8.63312 17.2854H20.5319C22.0271 17.2874 23.3169 16.2364 23.6174 14.7716L25.479 5.49107C25.599 4.87077 25.1935 4.27063 24.5733 4.15059Z"
                                fill="white" />
                            <path
                                d="M12.0493 21.1797C11.9797 19.5898 10.6677 18.3382 9.07646 18.3438C7.44007 18.4099 6.16711 19.7903 6.23324 21.4269C6.29669 22.9972 7.57395 24.2453 9.14511 24.2724H9.2166C10.8528 24.2007 12.121 22.816 12.0493 21.1797Z"
                                fill="white" />
                        </svg>
                    </a>
                </button>
                <li id="menu">
                    <i class="fa-solid fa-bars"></i>
                </li>
            </ul>
        </div>
        <div id="navigation_dropdown">
            <ul class="container">
                <span class="main_Links">
                    <li class="active navLink">
                        <a href="#home">
                            <!-- Home icon -->

                            الرئيسية
                        </a>
                    </li>

                    <li class="navLink">
                        <a href="#feelings">
                            <!-- About us -->

                            مرطبان رسائل المشاعر </a>
                    </li>

                    <li class="navLink" id="menuDropDownHolder">
                        <!-- Services -->
                        <a href="#dictionary">


                            دليل الرسائل


                        </a>



                    </li>

                    <li class="navLink">

                        <a href="#price">


                            السعر والعرض
                        </a>
                    </li>
                    <li>
                        <a href="./pages/contact.html">

                            تواصل معنا
                        </a>
                    </li>
                </span>
            </ul>
        </div>
    </nav>
    <main class="{{ Route::currentRouteName() == 'front.home' ? '' : 'innerPage' }}">

        @yield('content')

        <footer>
            <div class="container">
                <article data-aos="fade-up">
                    <img src="{{ asset('front/images/navLogo.png') }}" alt="Logo" />

                </article>
                <article data-aos="fade-up" data-aos-delay="200">
                    <h3>تواصل معنا</h3>
                    <ul>

                        <li>
                            <a href="tel:+0789651800">
                                <span class="contactIcon"><i class="fa-solid fa-phone-volume"></i>
                                </span>رقم الهاتف : 0789651800
                            </a>
                        </li>

                        <li>
                            <a href="mailto:info@gifttaif.com">
                                <span class="contactIcon">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>info@gifttaif.com
                            </a>
                        </li>
                        <li class="socials">
                            <a href="#" class="contactIcon">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <a href="#" class="contactIcon">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a href="#" class="contactIcon">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </li>
                    </ul>
                </article>
                <article data-aos="fade-up" data-aos-delay="300">
                    <h3> التوصيل متوفر لـ</h3>
                    <ul>

                        <li>
                            الأردن - السعودية - الامارات - البحرين - الكويت - عُمان - قطر - العراق
                        </li>
                    </ul>
                </article>
            </div>
        </footer>
    </main>
</body>

<!-- 1. Third-party libraries (that don’t depend on your code) -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<!-- 2. Lenis (module must come before your script if you use it inside) -->
<script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.27/bundled/lenis.min.js"></script>
<script>
    const lenis = new Lenis({
        duration: 1.5, // close to native (default ~0.4–0.5)
        smooth: true,
        lerp: 0.5, // very small easing factor (0.05–0.1 is subtle)
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);
</script>
<!-- 3. Your own scripts (that depend on libs being loaded) -->
<script src="{{ asset('front/js/script.js') }}" defer></script>

<!-- 4. Init AOS after everything -->
<script>
    AOS.init({
        duration: 1000,
        once: false,
    });
</script>
@yield('js')
</html>
