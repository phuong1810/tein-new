if($(window).width() > 768) {
  handleGoogleFontLoader();
} else {
  setTimeout(() => {
    handleGoogleFontLoader();
  }, 2000);
}
handleAntiSpamMailContact();
$(function () {
  // DOCUMENT READY
  gNaviHover();
  $(".iv-animate").bind("inview", function (event, visible) {
    if (visible == true) {
      $(this).addClass("animated");
    }
  });
  if ($(".js-btn-search").length > 0) {
    $(".js-btn-search").click(function(){
      const getScrollbarWidth = $(window).outerWidth() - $(window).innerWidth();
      $('.modal-search').addClass('show');
      $('body').css({'overflow':'hidden','padding-right':getScrollbarWidth});
    })
    $(".js-btn-close").click(function(){

      $('.modal-search').removeClass('show');
      $('body').removeAttr('style');
    })
    $(".modal-search-bg").click(function(){
      $('.modal-search').removeClass('show');
      $('body').removeAttr('style');
    })
  }
});

$(window).on("resize", function () {
  $(".navSub").css("display", "none");
  $(".gNavi .hasSub").removeClass("active");
});

$(window).on("scroll load", function () {
  if ($(window).scrollTop() > 60) $("body").addClass("fixHeader");
  else $("body").removeClass("fixHeader");

});


$('body').on('click', '.scrollToTop', function () {
  $('html, body').animate({ scrollTop: 0 }, 800);
  return false;
});
$('body').on('click', '.btn-lang', function () {
  $('.lst-lang').toggleClass('lst-lang-block');
  $(this).toggleClass('btn-lang-none');
});

if($('.js-close-call').length){
  $('body').on('click', '.js-close-call', function () {
    $('.c-box-call').toggleClass('active');
  });
  $(window).on("load resize", function () {
    if ($(window).width() < 768) {
      $('.c-box-call').addClass('active');
    } else {
      $('.c-box-call').removeClass('active');
    }
  });
}
if($('.js-ttl-footer').length){
  if ($(window).width() < 767) {
    $(".js-ttl-footer").click(function(){
     $(this).next().slideToggle();
     $(this).toggleClass('active');
    })
  }
}
