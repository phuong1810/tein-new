var isFirst = sessionStorage.getItem("firstLoad");

$(function () {
  setTimeout(function () {
    heightMv();
  }, 200);

  slideProductsCommon();
  $(".js-select").change(function(){
    var idhangxe = $(this).val();
    $.ajax({
      url: app_ajax_hangxe,
      type: 'post',
      dataType: 'json',
      data: {
        'idhangxe': idhangxe
      },
      success:function(data){
        var child_categories = data['child_categories'];
        var childSelect = $("#category-model"); // Đảm bảo bạn đã có phần tử này trong HTML
        childSelect.empty(); // Xóa các option cũ

        // Thêm option mặc định
        childSelect.append('<option selected>Chọn Model</option>');

        // Duyệt qua danh sách child_categories và thêm vào select
        child_categories.forEach(function (category) {
            childSelect.append('<option value="' + category.term_id + '">' + category.name + '</option>');
        });
      }
    })

  })

  if ($(".mySwiper").length) {
    var swipertop = new Swiper(".mySwiper", {
      draggable: true,
      loop: true,
      slidesPerView: 1,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      }
    });
  }
  $(".js-category").click(function(event){
    event.preventDefault()
    const idcat = $(this).data("id");
    $.ajax({
      url: app_ajax_product,
      type: 'post',
      data: {
        'idcat': idcat
      },
      success:function(result){
        $('.slide-products-common').html(result);
        slideProductsCommon();
      }
    })
  })
});


function heightMv() {
  if ($(".mv").length > 0) {
    var hWin = $(window).innerHeight();
    var hWin02 = $(window).outerHeight();
    var wWin = $(window).innerWidth();
    var hMv = hWin;
    $(".mv").css({
      height: hMv,
    });
  }
}

