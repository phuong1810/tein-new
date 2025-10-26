$(function () {
  $("a")
    .filter('[href^="http"], [href^="//"]')
    .not('[href*="' + window.location.host + '"]')
    .attr("rel", "noopener nofollow")
    .not(".is-trusted");
    // .attr("target", "_blank");
});

function handleClickToTop() {
  $('[rel~="js-to-top"]').on("click", function () {
    $("html, body").stop().animate({ scrollTop: 0 }, 800, "swing");
  });
}

function handleGoogleFontLoader() {
  (function (d) {
    WebFontConfig = {
      google: {
        display: "swap",
        families: [
          // DO NOT use ";" between font-weight number
          // Add "i" after font-weight number when you want to load ITALIC, ex: 500,500i (medium AND medium italic)
          // Always check <html> class to ensure the font-family and font-weight
          // https://github.com/theprojectsomething/webfontloader/tree/feature/google-fonts-v2#google
          "Inter:300,400,500,700,900",
        ],
      },
      active: function () {
        sessionStorage.fontsLoaded = true;
      },
    };

    var wf = d.createElement("script"),
      s = d.scripts[0];
    wf.src = JS_APP_URL + "wp/wp-content/themes/wp-templ/assets/js/lib/webfont.min.js";
    wf.async = true;
    wf.defer = true;
    s.parentNode.insertBefore(wf, s);
  })(document);
}

function handleAntiSpamMailContact() {
  if ($("#mailContact").length) {
    var address = "xxx" + "@" + "xxxxxxx.com";
    $("#mailContact")
      .attr("href", "mailto:" + address)
      .text(address);
  }
}


function slideProductsCommon() {
  if ($(".js-c-product").length) {
    var swiper = new Swiper(".js-c-product", {
      slidesPerView: 4,
      draggable: true,
      breakpoints: {
        0: {
          slidesPerView: 2,
          spaceBetween: 17,
          grid: {
            rows: 2, // Chỉ kích hoạt grid khi màn hình từ 768px trở lên
            fill: 'row', // Xếp theo hàng
          },
        },
        576: {
          slidesPerView: 2,
          spaceBetween: 17,
          grid: {
            rows: 2, // Chỉ kích hoạt grid khi màn hình từ 768px trở lên
            fill: 'row', // Xếp theo hàng
          },
        },
        768: {
          slidesPerView: 3,
          spaceBetween: 17,
        },
        992: {
          slidesPerView: 4,
          spaceBetween: 30,
        },
      },
      navigation: {
        nextEl: ".productsslide-btnprev",
        prevEl: ".productsslide-btnnext",
      },
    });
  }
}


function relatedSlide() {
  if ($(".js-relatedslide").length) {
    var swiper = new Swiper(".js-relatedslide", {
      draggable: true,
      breakpoints: {
        0: {
          slidesPerView: 2,
          spaceBetween: 5,
        },
        767: {
          slidesPerView: 2,
          spaceBetween: 5,
        },
        768: {
          slidesPerView: 4,
          spaceBetween: 30,
        },
      },
      navigation: {
        nextEl: ".related-btnnext",
        prevEl: ".related-btnprev",
      },
    });
  }
}

function articlesSlide() {
  if ($(".js-articlesslide").length) {
    var swiper = new Swiper(".js-articlesslide", {
      draggable: true,
      breakpoints: {
        0: {
          slidesPerView: 1,
          spaceBetween: 16,
        },
        767: {
          slidesPerView: 1,
          spaceBetween: 16,
        },
        768: {
          slidesPerView: 3,
          spaceBetween: 30,
        },
      },
      navigation: {
        nextEl: ".articles-btnnext",
        prevEl: ".articles-btnprev",
      },
    });
    handleLazy(function () {
      lazyloadInstance.update();
    });
  }
}