<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--=============== FAVICON ===============-->
    <link rel="shortcut icon" href="user_assets/assets/img/favicon.png" type="image/x-icon">

    <!--=============== REMIXICONS ===============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">

    <!--=============== SWIPER CSS ===============-->
    <link rel="stylesheet" href="user_assets/assets/css/swiper-bundle.min.css">

    <!--=============== CSS ===============-->
    <link rel="stylesheet" href="user_assets/assets/css/styles.css">

    @livewireStyles()

    <title>travel website</title>
</head>

<body>
    <!--==================== HEADER ====================-->
    @include('user_page.component.header')

    <!--==================== MAIN ====================-->
    <main class="main">
        {{ $slot }}
    </main>

    <!--==================== FOOTER ====================-->
    @include('user_page.component.footer')

    <!--========== SCROLL UP ==========-->
    <a href="" class="scroll-up" id="scroll_up">
        <i class="ri-arrow-up-line"></i>
    </a>

    @livewireScripts()
    <!--=============== SCROLLREVEAL ===============-->
    <script src="user_assets/assets/js/scrollreveal.min.js"></script>

    <!--=============== SWIPER JS ===============-->
    <script src="user_assets/assets/js/swiper-bundle.min.js"></script>

    <!--=============== MAIN JS ===============-->
    <script src="user_assets/assets/js/main.js"></script>
</body>

</html>
