$(document).ready(function () {
  if ($(".slick-slider").length) {
    $(".slick-slider").slick({
      dots: true,
      arrows: true,
      infinite: true,
      speed: 300,
      slidesToShow: 1,
      adaptiveHeight: true,
      prevArrow: '<button type="button" class="slick-prev">❮</button>',
      nextArrow: '<button type="button" class="slick-next">❯</button>',
    });
  } else {
    console.error("Slick Slider elements not found.");
  }

  $("[data-fancybox]").fancybox({
    loop: true,
    buttons: ["zoom", "slideShow", "fullScreen", "thumbs", "close"],
  });

  $(".accordion-button").on("click", function () {
    var target = $($(this).attr("data-target"));
    var isCollapsed = target.hasClass("show");

    if (isCollapsed) {
      target.removeClass("show").slideUp("fast");
    } else {
      $(".accordion-collapse.show").removeClass("show").slideUp("fast");
      target.addClass("show").slideDown("fast");
    }
  });

  var currentDate6 = new Date();
  var startDate = new Date(currentDate6);
  startDate.setDate(currentDate6.getDate() - 7);
  var endDate = new Date(currentDate6);
  endDate.setDate(currentDate6.getDate() + 1);
  var formattedStartDate =
    (startDate.getDate() < 10 ? "0" : "") +
    startDate.getDate() +
    "." +
    (startDate.getMonth() + 1 < 10 ? "0" : "") +
    (startDate.getMonth() + 1) +
    "." +
    startDate.getFullYear().toString().slice(-2); 
  var formattedEndDate =
    (endDate.getDate() < 10 ? "0" : "") +
    endDate.getDate() +
    "." +
    (endDate.getMonth() + 1 < 10 ? "0" : "") +
    (endDate.getMonth() + 1) +
    "." +
    endDate.getFullYear().toString().slice(-2);
  if ($(".start-date").length) {
    $(".start-date").text(formattedStartDate);
  }
  if ($(".end-date").length) {
    $(".end-date").text(formattedEndDate);
  }

  var countdownBlock = $("#countdown");
  if (countdownBlock.length) {
    var originalOffset = countdownBlock.offset().top;

    $(window).on("scroll", function () {
      var scrollTop = $(window).scrollTop();
      var blockHeight = countdownBlock.outerHeight();
      var activationOffset = 85;

      if (scrollTop > originalOffset - blockHeight + activationOffset) {
        countdownBlock.addClass("is-sticky");
      } else {
        countdownBlock.removeClass("is-sticky");
      }
    });
  }
});
