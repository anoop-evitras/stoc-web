<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <link rel="icon" type="image/png" href="favicon.ico">
  <?php include('components/header/fonts.php'); ?>

  <!-- Plugins Css-->
  <link rel="stylesheet" href="components/plugins/swiper-bundle.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />

  <!-- Common Css -->
  <link rel="stylesheet" href="components/common/main.min.css">

  <!-- Components Css -->
  <link rel="stylesheet" href="components/header/header.css">
  <link rel="stylesheet" href="components/home/homebanner/home-banner.css">
  <link rel="stylesheet" href="components/home/upcomingevents/upcomingevents.css">
   <link rel="stylesheet" href="components/home/churchfamily/churchfamily.css">
  <link rel="stylesheet" href="components/home/messagefrompriest/messagefrompriest.css">
  <link rel="stylesheet" href="components/home/parishmissionstatement/parishmissionstatement.css">
  <link rel="stylesheet" href="components/home/christiannews/christiannews.css">
  <link rel="stylesheet" href="components/home/homesundayschool/homesundayschool.css">
  <link rel="stylesheet" href="components/home/galleryhome/galleryhome.css">
  <link rel="stylesheet" href="components/home/homeprayer/homeprayer.css">
  <link rel="stylesheet" href="components/home/masstimes/masstimes.css">
  <link rel="stylesheet" href="components/footer/footer.css">


  <title>St. Thomas Orthodox Cathedral, Dubai </title>
</head>

<body>
  <?php include('components/header/header.php'); ?>
  <main class="home-page">
    <!-- homebanner -->
    <?php include('components/home/homebanner/home-banner.php'); ?>
    <!-- churchupcomingevents -->
    <?php include('components/home/upcomingevents/upcomingevents.php'); ?>
     <!-- churchfamily -->
    <?php include('components/home/churchfamily/churchfamily.php'); ?>
    <!-- messagefrompriest -->
    <?php include('components/home/messagefrompriest/messagefrompriest.php'); ?>
    <!-- parishmissionstatement -->
    <?php include('components/home/parishmissionstatement/parishmissionstatement.php'); ?>
    <!-- christiannews -->
    <?php  include('components/home/christiannews/christiannews.php'); ?>
    <!-- Buisness -->
    <?php include('components/home/masstimes/masstimes.php'); ?>
     <!-- galleryhome -->
    <?php  include('components/home/homesundayschool/homesundayschool.php'); ?>
    <!-- galleryhome -->
    <?php  include('components/home/galleryhome/galleryhome.php'); ?>
    <!-- homeprayer -->
    <?php  include('components/home/homeprayer/homeprayer.php'); ?>
  </main>
  <?php include('components/footer/footer.php'); ?>

  <!-- pagescript here... -->

  <!-- Plugins Js-->
  <script src="components/plugins/swiper.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>



  <script>
    var swiper = new Swiper(".meet-the-team-swiper", {
      slidesPerView: 3,
      spaceBetween: 15,
      breakpoints: {
        // when window width is >= 320px
        0: {
          slidesPerView: 1.3,
          spaceBetween: 15,
          centeredSlides: false,
        },
        // when window width is >= 640px
        768: {
          slidesPerView: 2,
          // centeredSlides: true,
          loop: false,
          // spaceBetween: 40
          spaceBetween: 20,
        },
        991: {
          slidesPerView: 3,
          // centeredSlides: true,
          loop: false,
          spaceBetween: 20
        },
        1200: {
          slidesPerView:4,
          spaceBetween: 25,
          // centeredSlides: true,
          loop: false,
          // spaceBetween: 40
        }
      },

      navigation: {
        nextEl: ".swiper-button-next.meet-next",
        prevEl: ".swiper-button-prev.meet-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      // mousewheel: true,
      // keyboard: true,
    });
  </script>


 <script>
    var swiper = new Swiper(".prayer-swiper", {
      slidesPerView: 3,
      spaceBetween: 15,
      breakpoints: {
        // when window width is >= 320px
        0: {
          slidesPerView: 1,
          spaceBetween: 15,
          centeredSlides: false,
        },
        // when window width is >= 640px
        768: {
          slidesPerView: 2,
          // centeredSlides: true,
          loop: false,
          // spaceBetween: 40
          spaceBetween: 20,
        },
        991: {
          slidesPerView: 3,
          // centeredSlides: true,
          loop: false,
          spaceBetween: 20
        },
        1200: {
          slidesPerView:3,
          spaceBetween: 25,
          // centeredSlides: true,
          loop: false,
          // spaceBetween: 40
        }
      },

      navigation: {
        nextEl: ".swiper-button-next.prayer-next",
        prevEl: ".swiper-button-prev.prayer-prev",
      },
      pagination: {
        el: ".swiper-pagination.prayerpage",
        clickable: true,
      },
      // mousewheel: true,
      // keyboard: true,
    });
  </script>

  <script>
    Fancybox.bind("[data-fancybox]", {
      Image: {
        zoom: true,
      },
    });
  </script>

</body>

</html>