$(function () {
  $('[rel~="js-back"]').on("click", function () {
    history.back();
  });
  $("#confirmform").on("click", "#btnSend", function (e) {
    e.preventDefault();
    $(this)
      .html("<div class='c-btn01--gray'><p><i class='arr'></i><span>送信中...</span></p></div>")
      .prop("disabled", true)
      .addClass("disabled");
    $("#confirmform").submit();
  });
});
