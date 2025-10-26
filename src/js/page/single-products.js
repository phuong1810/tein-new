function productsSlide() {
  if ($(".js-productsslide").length) {
    var swiper = new Swiper(".js-productsslide", {
      // slidesPerView: 3,
      slidesPerView: "auto",
      draggable: true,
      breakpoints: {
        0: {
          spaceBetween: 5,

        },
        767: {
          spaceBetween: 5,
        },
        768: {
          spaceBetween: 8,

        },
      },
      navigation: {
        nextEl: ".products-btnnext",
        prevEl: ".products-btnprev",
      },
      scrollbar: {
        el: '.products-scrollbar',
      }
    });
  }
  if ($(".js-thumb-main").length) {
    var slider = new Swiper('.js-thumb-main', {
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      thumbs: {
        swiper: swiper
      }
    });
  }
}

function showPrice() {
  if ($(".js-showprice").length) {
    $(".js-showprice").click(function(){
      const data_price = $(this).find(".txt").data("price");
      $(".price-change").text(data_price);
      $('.js-showprice').removeClass('is-active');
      if($(this).hasClass('is-active')){
        $(this).removeClass('is-active');
      }else{
          $(this).addClass('is-active');
      }
    });
  }
}



$(function() {
  productsSlide();
  showPrice();
  relatedSlide();
  if ($(".sec-related .related-ttl").length > 0) {
    $('.sec-related .related-ttl').matchHeight();
  }
  if ($(".faq-q").length) {
		$('.faq-q').click(function(){
			$(this).next().slideToggle();
      $(this).toggleClass('active');
		});
	}
});