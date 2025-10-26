<?php
$thisPageName = 'dai-ly';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');
?>
<script src="https://maps.google.com/maps/api/js?key=AIzaSyDMOtDES7H2PMYSNWUH_z4_T16804vMOMQ"
type="text/javascript"></script>

<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/dai-ly.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="dai-ly" class="dai-ly">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="c-submv">
      <div class="c-submv__box">
        <div class="box-bg">
          <img src="<?php echo createSVG(1440,296); ?>" data-src="<?php echo APP_ASSETS ?>img/common/mv.jpg" alt="製品紹介" width="1440" height="296" rel="js-lazy">
        </div>
        <h1 class="box-ttl">ĐẠI LÝ GẦN NHẤT</h1>
      </div>
    </div>
      <div class="inner_1400">
        <!-- Thanh tìm kiếm -->
        <div class="box-top">
          <div class="box-top-01 box-top-item">
            <input type="text" class="form-control py-2" placeholder="Nhập khu vực bạn muốn tìm kiếm">
          </div>
          <div class="box-top-02 box-top-item">
            <?php
              $parent_categories = get_terms(array(
                'taxonomy'    => 'dailycat',
                'hide_empty'  => 0,
                'child_of'  => 0,
                'parent'  => 0,
              ));
            ?>
            <?php if(!empty($parent_categories)) { ?>
              <select class="form-select py-2 js-form-select">
                <option selected>Chọn Thành Phố/Tỉnh</option>
                <?php foreach ($parent_categories as $parent_category) {?>
                <option value="<?php echo $parent_category->term_id ?>"><?php echo $parent_category->name; ?></option>
                <?php } ?>
              </select>
            <?php } ?>
          </div>
          <div class="box-top-03 box-top-item">
            <select class="form-select py-2" id="child-category">
              <option>Chọn Quận/Huyện</option>
            </select>
          </div>
        </div>
        <?php
          $params = array(
            'post_type'      => 'dai-ly',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        );

        $list_post = new WP_Query($params);
        ?>
        <h5 class="ttl-hethong">Hệ thống đại lý gần bạn (<?php echo $list_post->found_posts;?>)</h5>
        <button class="vitri" onclick="triggerGeo()" type="button">Vị trí hiện tại</button>
        <div class="box-border">

          <div class="row">
            <!-- Danh sách đại lý -->
            <div class="col-lg-4 position-relative">
              <div class="position-relative h-100">
                <div class="list-location position-absolute h-100" style="width:100%;overflow:auto">

                </div>
              </div>
            </div>

            <!-- Bản đồ -->
            <div class="col-lg-8">
                <div class="rounded" style="height: 500px;">
                  <div id="map" class="h-100"></div>

                </div>
            </div>
        </div>

        </div>
        <!-- Nội dung -->

    </div>

    <!-- Bootstrap 5.3 JS -->


    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
  <script>
    const app_ajax = "<?php echo get_bloginfo('template_directory') ?>/ajax_get_markers.php";
  </script>


  <script>
      function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Bán kính Trái Đất (km)
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c; // Khoảng cách (km)
        }

        function findNearestMarker(userLat, userLon) {
            let nearestIndex = 0;
            let minDistance = Infinity;

            markers.forEach((marker, index) => {
                const distance = calculateDistance(userLat, userLon, marker.getPosition().lat(), marker.getPosition().lng());
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestIndex = index;
                }
            });

            return nearestIndex;
        }
      function triggerMarkerClick(index) {
            var marker = markers[index]; // Lấy marker từ mảng `markers` (giả sử bạn đã lưu marker vào một mảng)
            google.maps.event.trigger(marker, 'click'); // Kích hoạt sự kiện click trên marker tương ứng
        }
        var markers = [];

        function triggerGeo(){
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    userLocation = {
                        lat: position.coords.latitude,
                        lon: position.coords.longitude
                    };


                    const nearestIndex = findNearestMarker(userLocation.lat, userLocation.lon);
                    triggerMarkerClick(nearestIndex);
                });
            }
          }
      $().ready(function(){

        function generateRandomLocations(count, maxLat = 90, maxLon = 180) {
    const locations = [];
    const workTimeOptions = ["8:00 - 12:00", "9:00 - 18:00", "7:30 - 16:30", "10:00 - 20:00"]; // Các khung giờ làm việc
    const baseLat = -33.890542;
const baseLng = 151.274856;
const range = 5;


    for (let i = 0; i < count; i++) {

        const location = {
            lat:baseLat,
            lon:baseLng,
            name: `Location ${i + 1}`,
            phone: `090${Math.floor(Math.random() * 9000000 + 1000000)}`, // Random số điện thoại

            workTime: workTimeOptions[Math.floor(Math.random() * workTimeOptions.length)] // Random khung giờ làm việc
        };

        locations.push(location);
    }

    return locations;
}

        function triggerMarkerClick(index) {
            const marker = markers[index];
            google.maps.event.trigger(marker, 'click');
        }


          function loadMap(locations){

            var $listlocation = $('.list-location');
            $listlocation.html('');

    var map = new google.maps.Map(document.getElementById('map'), {
      zoom: 10,
      center: new google.maps.LatLng(locations[0][1],locations[0][2]),
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });


                 var infowindow = new google.maps.InfoWindow();


                  markers = [];
                  var marker, i;
                      var image = new google.maps.MarkerImage("data:image/png;base64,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", null, null, null, new google.maps.Size(40, 52));
                    for (i = 0; i < locations.length; i++) {
                      marker = new google.maps.Marker({
                        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
                        map: map,
                    icon:image,
                      });
                      markers.push(marker); // Lưu marker vào mảng
                      google.maps.event.addListener(marker, 'click', (function(marker, i) {
                        return function() {
                          infowindow.setContent(locationHtml);
                          infowindow.open(map, marker);
                        }
                      })(marker, i));

                      var locationHtml = `
                      <div class="item-daily" onclick="triggerMarkerClick(${i})">
                          <h3 class="daily-ttl">${locations[i][0]}</h3>
                          <p class="daily-address">${locations[i][5]}</p>
                          <p class="daily-clock">${locations[i][4]}</p>

                          <p class="d-flex justify-content-between mb-0">
                            <a class="daily-phone" href="tel:${locations[i][3]}">${locations[i][3]}</a>
                            <a class="daily-map" target="_blank" href="https://www.google.com/maps/dir//${locations[i][1]},${locations[i][2]}" class="text-primary">Xem chỉ đường</a>
                          </p>
                      </div>
                  `;

                  // Chèn nội dung vào container
                  $listlocation.append(locationHtml);
          }





          }


          $.ajax({
            url:app_ajax,
            type:"post",
            success:function(data){
              var locations = data['locations'];
              loadMap(shuffleArray(locations));
            }
          })

          $(".form-select").change(function(){
            var idcat = $(".js-form-select").val();
            var idcat2 = $("#child-category").val();
            console.log(idcat);
            $.ajax({
              url: app_ajax,
              type: 'post',
              dataType: 'json',
              data: {
                  'idcat': idcat,
                  'idcat2': idcat2

              },

              // type:"post",
              success:function(data){

                var locations = data['locations'];
                var child_categories = data['child_categories'];
                loadMap(shuffleArray(locations));
                var childSelect = $("#child-category"); // Đảm bảo bạn đã có phần tử này trong HTML
                childSelect.empty(); // Xóa các option cũ

                // Thêm option mặc định
                childSelect.append('<option selected>Chọn Quận/Huyện</option>');

                // Duyệt qua danh sách child_categories và thêm vào select
                child_categories.forEach(function (category) {
                    childSelect.append('<option value="' + category.term_id + '">' + category.name + '</option>');
                });
              }
            })

          })
          // $(".form-select").first().trigger("change");
      })

      function shuffleArray(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        // Lấy chỉ số ngẫu nhiên từ 0 đến i
        const j = Math.floor(Math.random() * (i + 1));

        // Hoán đổi phần tử arr[i] và arr[j]
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}


    </script>
</body>

</html>