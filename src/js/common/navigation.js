function gNaviHover() {
  var btn = $(".gNavi .hasSub");
  var btn2 = $(".is-ipad .gNavi .hasSub");
  var submenu = $(".navSub");
  var browserWidth = $(window).width();
  $(btn).hover(function() {
    var shownav = $(this).find(".navSub");

    if (browserWidth > 767) {
      if($(shownav).css("display") == "none") {
        $(shownav).stop().slideDown(200);
        $(this).addClass('active');
      }else{
        $(shownav).stop().slideUp(0);
        $(this).removeClass('active');
      }
    }
  },
  function() {
    var shownav = $(this).find(".navSub");
    browserWidth = $(window).width();
    if (browserWidth > 767) {
      $(shownav).stop().slideUp(0);
      $(this).removeClass('active');
    }
  });
  // Xử lý click
  if (browserWidth > 767) {
    $(btn2).off('mouseenter mouseleave');
    $(btn2).click(function (e) {
      e.preventDefault();
      submenu = $(this).find(".navSub");
      if ($(this).hasClass("active")) {
        submenu.stop().slideUp(200);
        $(this).removeClass("active");
      } else {
        submenu.stop().slideDown(200);
        $(this).addClass("active");
      }
    });
  }
}

$('.closeSub').click(function(){
  $(this).parent(".navSub").stop().slideUp(200);
  $(this).parents(".hasSub").removeClass('active');
});
/* end gNavi PC */


/* menu header SP */
$('.hamberger').click(function(){
  $(this).toggleClass("active");
  $("body").toggleClass("layerOn");
});

$('.gNavi .hasSub .plus').click(function(){
  $(this).parent('.hasSub').toggleClass("active");
  $(this).next('.navSub').stop().slideToggle(200);
});
$('.close_layer, .gNavi li a').click(function(){
  $('.hamberger').removeClass("active");
  $("body").toggleClass("layerOn");
});
