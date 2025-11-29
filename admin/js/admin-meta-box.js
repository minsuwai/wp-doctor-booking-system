jQuery(document).ready(function ($) {
  $(".dbs-tabs-nav li").click(function () {
    var tab_id = $(this).data("tab");

    // Switch active tab
    $(this).siblings().removeClass("active");
    $(this).addClass("active");

    $(this).closest(".dbs-meta-box").find(".dbs-tab").removeClass("active");
    $("#" + tab_id).addClass("active");
  });
});
