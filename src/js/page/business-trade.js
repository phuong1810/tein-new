
function removeSrc() {
  $(".modal .modal-img img.pc").attr("alt", "").attr("src", "");
  $(".modal .modal-img img.sp").attr("alt", "").attr("src", "");
}
$(function() {
  if ($(".c-strengths .ttl-strengths").length > 0) {
    $('.c-strengths .ttl-strengths').matchHeight();
  }
  if ($(".sec-related .related-ttl").length > 0) {
    $('.sec-related .related-ttl').matchHeight();
  }
  if ($(".js-btn-popup").length > 0) {
    $(".js-btn-popup").click(function(){
      $(".modal .modal-txt p").text("");
      const getScrollbarWidth = $(window).outerWidth() - $(window).innerWidth();
      const ttl = $(this).data("ttl");
      const img = $(this).data("img");
      const imgSp = $(this).data("img-sp");
      const txt = $(this).data("txt");

      $(".modal .modal-img img.pc").attr("src", img);
      $(".modal .modal-img img.pc").attr("alt", ttl);
      $(".modal .modal-img img.sp").attr("src", imgSp);
      $(".modal .modal-img img.sp").attr("alt", ttl);
      $(".modal .modal-txt p").text(txt);
      handleLazy(function () {
        lazyloadInstance.update();
      });
      $('.modal').addClass('show');
      $('body').css({'overflow':'hidden','padding-right':getScrollbarWidth});
    })
    $(".modal-close").click(function(){
      removeSrc();
      $('.modal').removeClass('show');
      $('body').removeAttr('style');
    })
    $(".modal").click(function(){
      removeSrc();
      $('.modal').removeClass('show');
      $('body').removeAttr('style');
    })
  }
  relatedSlide();
});