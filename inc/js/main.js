

jQuery(function($) {

  $('.demo').slick({
    slidesToShow: 3,          // Desktop: 3 slides
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2500,
    dots: true,
    arrows: true,
    infinite: true,
    speed: 600,

    responsive: [
      {
        breakpoint: 1024,     // Tablet
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,      // Mobile
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });

});
